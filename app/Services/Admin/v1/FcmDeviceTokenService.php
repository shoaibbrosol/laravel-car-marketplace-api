<?php

declare(strict_types=1);

namespace App\Services\Admin\v1;

use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class FcmDeviceTokenService
{
    protected int $cacheTtl = 3600;

    /* ============================
     |  LOGIN / REGISTER
     ============================ */

    public function handleLogin(
        User $user,
        ?string $deviceToken,
        ?string $platform,
        ?string $deviceId = null
    ): array {
        return $this->storeTokenIfProvided($user, $deviceToken, $platform, $deviceId, 'Login');
    }

    public function handleRegister(
        User $user,
        ?string $deviceToken,
        ?string $platform,
        ?string $deviceId = null
    ): array {
        return $this->storeTokenIfProvided($user, $deviceToken, $platform, $deviceId, 'Register');
    }

    private function storeTokenIfProvided(
        User $user,
        ?string $deviceToken,
        ?string $platform,
        ?string $deviceId,
        string $context
    ): array {
        if (!$deviceToken) {
            return $this->success("$context without device token");
        }

        return $this->storeToken($user, $deviceToken, $platform, $deviceId);
    }

    /* ============================
     |  LOGOUT
     ============================ */

    public function handleLogout(User $user, ?string $deviceId = null, ?string $platform = null): array
    {
        if (!$deviceId) {
            return $this->error('Device ID is required for logout');
        }

        $query = DeviceToken::where('user_id', $user->id)
            ->where('device_id', $deviceId);

        if ($platform) {
            $query->where('platform', $platform);
        }

        $deleted = $query->forceDelete();

        $this->clearCache($user->id, $platform);

        return $this->success("{$deleted} device token(s) removed");
    }


    /* ============================
     |  STORE TOKEN
     ============================ */

    public function storeToken(
        User $user,
        string $deviceToken,
        string $platform,
        ?string $deviceId = null
    ): array {
        $deviceToken = $this->normalizeToken($deviceToken);

        if (!$deviceToken) {
            return $this->error('Invalid device token');
        }

        if (!in_array($platform, ['android', 'ios', 'web'], true)) {
            return $this->error('Invalid platform');
        }

        // Device ID must be provided, otherwise skip saving
        if (!$deviceId) {
            return $this->success('Device token not stored: device_id missing');
        }

        // Unique per user + device_id
        $token = DeviceToken::updateOrCreate(
            [
                'user_id' => $user->id,
                'device_id' => $deviceId,
            ],
            [
                'device_token' => $deviceToken,
                'platform' => $platform,
                'fcm_instance' => 'default',
                'is_active' => true,
                'last_active_at' => now(),
            ]
        );

        $this->clearCache($user->id, $platform);

        return $this->success('Device token stored successfully', [
            'id' => $token->id,
            'device_id' => $token->device_id,
            'platform' => $token->platform,
        ]);
    }

    /* ============================
     |  GET USER TOKENS
     ============================ */

    public function getUserTokens(int $userId, ?string $platform = null)
    {
        $cacheKey = $this->cacheKey($userId, $platform);

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($userId, $platform) {
            $query = DeviceToken::where('user_id', $userId)
                ->whereNotNull('device_token');

            if ($platform) {
                $query->where('platform', $platform);
            }

            return $query->latest('last_active_at')->get();
        });
    }

    /* ============================
     |  HELPERS
     ============================ */

    private function normalizeToken(?string $token): ?string
    {
        $token = trim((string) $token);
        return ($token === '' || $token === 'null') ? null : $token;
    }

    private function cacheKey(int $userId, ?string $platform): string
    {
        return 'user_device_tokens_' . $userId . '_' . ($platform ?? 'all');
    }

    private function clearCache(int $userId, ?string $platform): void
    {
        Cache::forget($this->cacheKey($userId, $platform));
        Cache::forget($this->cacheKey($userId, null));
    }

    private function success(string $message, array $data = []): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];
    }

    private function error(string $message): array
    {
        return [
            'success' => false,
            'message' => $message,
        ];
    }
}
