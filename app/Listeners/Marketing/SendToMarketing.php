<?php

namespace App\Listeners\Marketing;

use App\Services\Marketing\MarketingEventService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendToMarketing implements ShouldQueue
{
    use InteractsWithQueue;

    protected MarketingEventService $marketing;

    public function __construct(MarketingEventService $marketing)
    {
        $this->marketing = $marketing;
    }

    /**
     * Handle all marketing events.
     */
    public function handle(object $event): void
    {
        Log::info('Marketing Listener Fired', [
            'event_class' => get_class($event),
        ]);
        // Convert Event Object → Array Payload
        $payload = $this->extractPayload($event);

        // Event Name = Class Name
        $eventName = class_basename($event);

        Log::info('Marketing Listener Dispatching To Service', [
            'event_name' => $eventName,
        ]);

        // Send to Marketing Service
        $this->marketing->track($eventName, $payload);
    }

    /**
     * Extract public properties from event
     */
    private function extractPayload(object $event): array
    {
        return collect(get_object_vars($event))
            // Remove socket helper field and any nulls so downstream channels (GA4, Facebook) don't see unsupported params
            ->reject(static function ($value, $key) {
                return $key === 'socket' || $value === null;
            })
            ->map(function ($value) {
                // If it's already an array, return as-is
                if (is_array($value)) {
                    return $value;
                }
                // Convert model instances to arrays for payload
                if (is_object($value) && method_exists($value, 'toArray')) {
                    return $value->toArray();
                }
                return $value;
            })
            ->toArray();
    }
}
