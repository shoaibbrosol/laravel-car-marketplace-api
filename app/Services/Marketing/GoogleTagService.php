<?php

declare(strict_types=1);

namespace App\Services\Marketing;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class GoogleTagService
{
    private string $measurementId;
    private string $apiSecret;
    private bool $debug;

    public function __construct()
    {
        $measurementId = config('services.ga4.measurement_id');
        $apiSecret = config('services.ga4.api_secret');
        $debug = config('services.ga4.debug');

        $this->measurementId = is_string($measurementId) ? $measurementId : '';
        $this->apiSecret = is_string($apiSecret) ? $apiSecret : '';
        $this->debug = (bool) $debug;
    }

    public function track(string $eventName, array $payload): void
    {
        Log::info('Tracking GA4 Event Started', [
            'event_name' => $eventName,
            'payload' => $payload,
        ]);

        // GA4 does not allow params with explicit null values
        //unset($payload['socket']);
        $payload = array_filter($payload, static fn($value) => null !== $value);

        $endpoint = $this->debug
            ? 'https://www.google-analytics.com/debug/mp/collect'
            : 'https://www.google-analytics.com/mp/collect';

        if (null === $this->measurementId || null === $this->apiSecret) {
            Log::warning('GA4 tracking skipped due to missing configuration', [
                'measurement_id' => $this->measurementId,
                'api_secret_set' => null !== $this->apiSecret,
            ]);

            return;
        }

        // Build the request body (Measurement Protocol v2 expects measurement_id and api_secret in query string)
        $body = [
            'client_id' => $payload['event_id'] ?? uniqid('client_', true), // Use event_id as client_id for deduplication
            'events' => [
                [
                    'name' => $eventName,
                    'params' => $payload,
                ],
            ],
        ];

        // Attach measurement_id and api_secret as query parameters, not in JSON body
        $url = $endpoint . '?' . http_build_query([
            'measurement_id' => $this->measurementId,
            'api_secret' => $this->apiSecret,
        ]);

        // Send POST call with the built body
        $response = Http::post($url, $body);

        // Log response for debugging
        if ($this->debug) {
            Log::info('GA4 Debug Response', $response->json());
        } else {
            Log::info('GA4 Event Tracked', [
                'event_name' => $eventName,
                'status' => $response->status(),
            ]);
        }
    }
}
