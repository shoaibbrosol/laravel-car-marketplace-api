<?php

namespace App\Jobs\Marketing;

use App\Services\Marketing\GoogleTagService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TrackGoogleAnalyticsEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds the job can run before timing out.
     */
    public int $timeout = 30;

    public function __construct(
        protected string $eventName,
        protected array $payload
    ) {}

    /**
     * Execute the job.
     */
    public function handle(GoogleTagService $googleTagService): void
    {
        \Illuminate\Support\Facades\Log::info('GA4 Job Started', [
            'event_name' => $this->eventName,
            'event_id' => $this->payload['event_id'] ?? null,
        ]);

        $googleTagService->track($this->eventName, $this->payload);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        \Illuminate\Support\Facades\Log::error('Google Analytics tracking failed', [
            'event_name' => $this->eventName,
            'error' => $exception->getMessage(),
        ]);
    }
}
