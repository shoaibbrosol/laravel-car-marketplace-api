<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\Notification;
use App\Models\DeviceToken;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Google\Service\CloudSearch\UserId;
use Illuminate\Support\Facades\Log;

class FirebaseNotificationService
{
    protected string $projectId;
    protected string $credentialsPath;
    protected int $tokenCacheTime = 3500; // seconds
    protected int $duplicatePreventionDays = 90;

    public function __construct()
    {
        $this->projectId = config('services.firebase.project_id');
        $this->credentialsPath = base_path(config('services.firebase.google_application_credentials'));
    }

    /**
     * Get Firebase Access Token with caching
     */
    public function getAccessToken(): array
    {
        $cacheKey = 'firebase_access_token_' . md5($this->credentialsPath);

        return Cache::remember($cacheKey, $this->tokenCacheTime, function () {
            if (!file_exists($this->credentialsPath)) {
                return ['status' => false, 'token' => [], 'message' => 'Firebase credentials not found'];
            }

            try {
                $client = new GoogleClient();
                $client->setAuthConfig($this->credentialsPath);
                $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
                $client->setHttpClient(new \GuzzleHttp\Client([
                    'timeout' => 30,
                    'verify' => config('services.firebase.verify_ssl', true),
                ]));

                $token = $client->fetchAccessTokenWithAssertion();

                if (!isset($token['access_token'])) {
                    throw new \Exception('Access token missing in response');
                }

                $token['created_at'] = time();
                $token['expires_at'] = time() + $this->tokenCacheTime;

                return ['status' => true, 'token' => $token, 'message' => 'Token retrieved'];

            } catch (\Exception $e) {
                return ['status' => false, 'token' => [], 'message' => $e->getMessage()];
            }
        });
    }

    /**
     * Generate notification hash for duplicate prevention
     */
    private function generateNotificationHash(string $title, string $body, string $type, array $data, int $userId): string
    {
        ksort($data);
        return md5(serialize([
            'title' => trim($title),
            'body' => trim($body),
            'type' => $type,
            'data' => $data,
            'user_id' => $userId,
        ]));
    }

    /**
     * Check for duplicate notification
     */
    private function isDuplicateNotification(int $userId, string $hash, ?Carbon $since = null): bool
    {
        $since = $since ?? now()->subDays($this->duplicatePreventionDays);

        return Notification::where('user_id', $userId)
            ->where('created_at', '>=', $since)
            ->where(function ($q) {
                $q->where('is_sent', true)
                  ->orWhere('created_at', '>=', now()->subMinutes(30));
            })
            ->whereJsonContains('additional_parameters->notification_hash', $hash)
            ->exists();
    }

    /**
     * Acquire distributed notification lock
     */
    private function acquireLock(int $userId, string $hash, ?string $jobId = null): bool
    {
        $lockKey = "notification_lock:$userId:$hash";
        $jobId = $jobId ?? Str::uuid()->toString();

        if (Cache::getStore() instanceof \Illuminate\Cache\RedisStore) {
            return Cache::lock($lockKey, 300)->get();
        }

        return !Notification::where('user_id', $userId)
            ->whereJsonContains('additional_parameters->notification_hash', $hash)
            ->where('created_at', '>=', now()->subMinutes(2))
            ->exists();
    }

    private function releaseLock(int $userId, string $hash): void
    {
        $lockKey = "notification_lock:$userId:$hash";
        if (Cache::getStore() instanceof \Illuminate\Cache\RedisStore) {
            Cache::lock($lockKey)->release();
        }
    }

    /**
     * Prepare FCM payload
     */
    private function preparePayload(
        string $title,
        string $body,
        array $data = [],
        ?string $token = null,
        ?string $topic = null,
        int $ttl = 3600,
        string $priority = 'high',
        bool $silent = false
    ): array 
    {
        $payload = [
            'message' => [
                'android' => [
                    'ttl' => $ttl . 's',
                    'priority' => $priority,
                    'notification' => ['sound' => $silent ? null : 'default', 'channel_id' => 'high_importance_channel']
                ],
                'apns' => [
                    'headers' => ['apns-priority' => $priority === 'high' ? '10' : '5'],
                    'payload' => [
                        'aps' => [
                            'sound' => $silent ? null : 'default',
                            'badge' => 1,
                        ]
                    ]
                ]
            ]
        ];

        // Add notification data if provided and not empty
        if (!empty($data)) {
            $formattedData = $this->formatData($data);
            // Make sure data is an associative array (map)
            if ($this->isAssociativeArray($formattedData)) {
                $payload['message']['data'] = $formattedData;
            }
        }

        if (!$silent) {
            $payload['message']['notification'] = ['title' => $title, 'body' => $body];
            $payload['message']['apns']['payload']['aps']['alert'] = ['title' => $title, 'body' => $body];
        }

        if ($token) $payload['message']['token'] = $token;
        elseif ($topic) $payload['message']['topic'] = $topic;

        if ($silent) $payload['message']['android']['direct_boot_ok'] = true;

        return $payload;
    }

    private function formatData(array $data): array
    {
        $formatted = [];
        
        foreach ($data as $key => $value) {
            // Ensure key is string and value is scalar or properly serialized
            $stringKey = (string) $key;
            
            if (is_array($value) || is_object($value)) {
                $formatted[$stringKey] = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            } elseif (is_scalar($value) || is_null($value)) {
                $formatted[$stringKey] = (string) $value;
            }
            // Skip other types
        }
        
        return $formatted;
    }

    private function isAssociativeArray(array $array): bool
    {
        if (empty($array)) return true;
        
        foreach (array_keys($array) as $key) {
            if (!is_string($key)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Send to single device
     */
    public function sendToDevice(
        string $deviceToken,
        int $userId,
        string $title,
        string $body,
        array $data = [],
        string $type = '',
        ?array $accessToken = null,
        int $ttl = 3600,
        string $priority = 'high',
        bool $silent = false,
        ?string $jobId = null
    ): array {
        if (empty($deviceToken) || $deviceToken === 'null') {
            return ['success' => false, 'message' => 'Invalid device token', 'user_id' => $userId, 'device_token' => $deviceToken, 'is_duplicate' => false];
        }

        $hash = $this->generateNotificationHash($title, $body, $type, $data, $userId);

        // if ($this->isDuplicateNotification($userId, $hash)) {
        //     return ['success' => false, 'message' => 'Duplicate notification prevented', 'user_id' => $userId, 'is_duplicate' => true];
        // }

        // if (!$this->acquireLock($userId, $hash, $jobId)) {
        //     return ['success' => false, 'message' => 'Notification is being processed', 'user_id' => $userId, 'is_duplicate' => true];
        // }

        if (!$accessToken) {
            $tokenResult = $this->getAccessToken();
            if (!$tokenResult['status']) {
                $this->releaseLock($userId, $hash);
                return ['success' => false, 'message' => 'Failed to get Firebase token', 'user_id' => $userId, 'is_duplicate' => false];
            }
            $accessToken = $tokenResult['token'];
        }

        $payload = $this->preparePayload($title, $body, $data, $deviceToken, null, $ttl, $priority, $silent);
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $accessToken['token_type'] . ' ' . $accessToken['access_token'],
            ])->post("https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send", $payload);

            $this->releaseLock($userId, $hash);

            $responseData = $response->json();
            
            if (isset($response['error']) && $response['error']['details'] && $response['error']['details'][0]['errorCode'] === 'UNREGISTERED') {
                $deviceToken = DeviceToken::where('user_id', $userId);
                $deviceToken->device_token = null;
                $deviceToken->save();
            }

            if ($response->successful()) {
                Log::info('FCM notification sent successfully', [
                    'user_id' => $userId,
                    'device_token' => substr($deviceToken, 0, 15) . '***', // mask token
                    'fcm_message_id' => $responseData['name'] ?? null,
                    'response' => $responseData,
                    'status_code' => $response->status(),
                ]);
            } else {
                Log::error('FCM notification failed', [
                    'user_id' => $userId,
                    'device_token' => substr($deviceToken, 0, 15) . '***',
                    'response' => $responseData,
                    'status_code' => $response->status(),
                ]);
            }

            if ($response->successful()) {
                $notificationId = $this->createNotificationRecord($userId, $title, $body, $type, $data, $hash, true);
                return ['success' => true, 'fcm_message_id' => $responseData['name'] ?? null, 'user_id' => $userId, 'notification_id' => $notificationId, 'device_token' => $deviceToken, 'is_duplicate' => false];
            }

            return [
                'success' => false,
                'message' => $responseData['error']['message'] ?? 'Unknown error',
                'user_id' => $userId,
                'device_token' => $deviceToken,
                'status_code' => $response->status(),
                'is_duplicate' => false
            ];

        } catch (\Exception $e) {
            $this->releaseLock($userId, $hash);
            return ['success' => false, 'message' => $e->getMessage(), 'user_id' => $userId, 'device_token' => $deviceToken, 'is_duplicate' => false];
        }
    }

    /**
     * Send to all user's devices
     */
    public function sendToUser(int $userId, string $title, string $body, array $data = [], string $type = '', ?string $platform = null, bool $silent = false): array
    {
        $query = DeviceToken::where('user_id', $userId)->whereNotNull('device_token')->where('device_token', '!=', '');
        if ($platform) $query->where('platform', $platform);

        $tokens = $query->get();
        if ($tokens->isEmpty()) {
            return ['success' => false, 'message' => 'No active device tokens', 'user_id' => $userId, 'results' => []];
        }

        $tokenResult = $this->getAccessToken();
        if (!$tokenResult['status']) {
            return ['success' => false, 'message' => 'Failed to get Firebase token', 'user_id' => $userId, 'results' => []];
        }

        $results = [];
        foreach ($tokens as $device) {
            $results[] = $this->sendToDevice($device->device_token, $userId, $title, $body, $data, $type, $tokenResult['token'], 3600, 'high', $silent);
        }

        $successCount = count(array_filter($results, fn($r) => $r['success']));
        $failedCount = count($results) - $successCount;

        return [
            'success' => $successCount > 0,
            'message' => "Sent to {$successCount}, failed {$failedCount}",
            'user_id' => $userId,
            'total_devices' => count($tokens),
            'successful' => $successCount,
            'failed' => $failedCount,
            'results' => $results,
        ];
    }

    /**
     * Create notification record
     */
    private function createNotificationRecord(int $userId, string $title, string $body, string $type, array $data, string $hash, bool $sent = false): string
    {
        try {
            $additional = array_merge($data, ['notification_hash' => $hash]);
            $notification = Notification::create([
                'user_id' => $userId,
                'notification_type' => $type,
                'notification_title' => $title,
                'notification_msg' => $body,
                'additional_parameters' => $additional,
                'click_action_url' => $data['click_action'] ?? $data['click_action_url'] ?? null,
                'is_sent' => $sent,
                'sent_at' => $sent ? now() : null,
                'notifiable_id' => $data['notifiable_id'] ?? null,
                'notifiable_type' => $data['notifiable_type'] ?? null,
            ]);
            return $notification->id;
        } catch (\Exception $e) {
            return 'failed_' . time() . '_' . $userId;
        }
    }

    public function cleanupOldNotifications(int $days = 90): int
    {
        return Notification::where('created_at', '<', now()->subDays($days))->delete();
    }

    public function cleanupInactiveTokens(int $daysInactive = 30): int
    {
        $cutoff = now()->subDays($daysInactive);
        $tokens = DeviceToken::where('created_at', '<', $cutoff)->where('updated_at', '<', $cutoff)->get();
        foreach ($tokens as $token) $token->delete();
        return count($tokens);
    }

    public function getUserDeviceTokens(int $userId, ?string $platform = null)
    {
        $query = DeviceToken::where('user_id', $userId);
        if ($platform) $query->where('platform', $platform);
        return $query->get();
    }
}