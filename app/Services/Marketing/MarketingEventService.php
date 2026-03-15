<?php

namespace App\Services\Marketing;

use App\Jobs\Marketing\TrackGoogleAnalyticsEvent;
use App\Jobs\Marketing\TrackFacebookConversionEvent;
use Illuminate\Support\Facades\Log;

class MarketingEventService
{
    protected FacebookConversionService $facebook;
    protected GoogleTagService $google;

    public function __construct(
        FacebookConversionService $facebook,
        GoogleTagService $google
    ) {
        $this->facebook = $facebook;
        $this->google   = $google;
    }

    /**
     * Track event across all marketing channels
     */
    public function track(string $eventName, array $payload = []): void
    {
        // Normalize payload early (remove null/unsupported values)
        //unset($payload['socket']);
        $payload = array_filter($payload, static fn ($value) => $value !== null);

        Log::info('Marketing Service Received Event', [
            'event_name' => $eventName,
            'payload' => $payload,
        ]);

        // Add common metadata
        $payload['event_time'] = now()->timestamp;
        $payload['event_id']   = uniqid('evt_', true);

        // Enrich with basic customer information for downstream channels (e.g. Facebook CAPI)
        try {
            $request = request();

            if ($request) {
                // Browser identifiers used by Facebook when email/phone are missing
                $payload['client_ip_address'] = $payload['client_ip_address']
                    ?? $request->ip();

                $payload['client_user_agent'] = $payload['client_user_agent']
                    ?? $request->userAgent();

                // Attach authenticated user email if not already present
                if (! isset($payload['email']) && $request->user()) {
                    $email = $request->user()->email ?? null;

                    if ($email) {
                        $payload['email'] = $email;
                    }
                }
            }
        } catch (\Throwable $e) {
            // In CLI / queue contexts there may be no HTTP request; fail silently
            Log::debug('Marketing Service: request context unavailable for enrichment', [
                'exception' => $e->getMessage(),
            ]);
        }

        // Dispatch tracking events to queue with retry logic
        Log::info('Queuing Marketing Jobs', [
            'event_name' => $eventName,
            'payload_event_id' => $payload['event_id'],
        ]);

        TrackGoogleAnalyticsEvent::dispatch($eventName, $payload);
        TrackFacebookConversionEvent::dispatch($eventName, $payload);
    }
}
