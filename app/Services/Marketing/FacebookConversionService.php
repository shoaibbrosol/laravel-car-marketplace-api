<?php

declare(strict_types=1);

namespace App\Services\Marketing;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class FacebookConversionService
{
    private string $pixelId;
    private string $accessToken;

    public function __construct()
    {
        $pixelId = config('services.facebook.pixel_id');
        $accessToken = config('services.facebook.access_token');

        $this->pixelId = is_string($pixelId) ? $pixelId : '';
        $this->accessToken = is_string($accessToken) ? $accessToken : '';
    }

    public function track(string $eventName, array $payload): void
    {
        Log::info('Facebook Conversion Tracking Started', [
            'event_name' => $eventName,
            'payload' => $payload,
        ]);

        if (null === $this->pixelId || null === $this->accessToken) {
            Log::warning('Facebook Conversion Tracking skipped due to missing configuration', [
                'pixel_id' => $this->pixelId,
                'access_token_set' => null !== $this->accessToken,
            ]);
            return;
        }

        $url = "https://graph.facebook.com/v18.0/{$this->pixelId}/events";

        // Build user_data with only non-empty fields to satisfy Facebook CAPI requirements
        $userData = [];

        if ( ! empty($payload['email'])) {
            // Facebook expects lowercased, trimmed email hashed with SHA-256
            $normalizedEmail = mb_strtolower(trim((string) $payload['email']));
            $userData['em'] = hash('sha256', $normalizedEmail);
        }

        if ( ! empty($payload['client_ip_address'])) {
            $userData['client_ip_address'] = $payload['client_ip_address'];
        }

        if ( ! empty($payload['client_user_agent'])) {
            $userData['client_user_agent'] = $payload['client_user_agent'];
        }

        if (empty($userData)) {
            Log::warning('Facebook Conversion user_data is empty; event may not be matchable', [
                'event_name' => $eventName,
                'payload_keys' => array_keys($payload),
            ]);
        }

        $body = [
            'data' => [
                [
                    'event_name' => $eventName,
                    'event_time' => $payload['event_time'],
                    'event_id'   => $payload['event_id'],
                    'user_data'  => $userData,
                    'custom_data' => $payload,
                ],
            ],
            'access_token' => $this->accessToken,
        ];

        $response = Http::post($url, $body);

        Log::info('Facebook Conversion Tracking Response', [
            'event_name' => $eventName,
            'status' => $response->status(),
            'body' => $response->json(),
        ]);
    }
}
