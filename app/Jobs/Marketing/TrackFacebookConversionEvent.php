<?php

namespace App\Jobs\Marketing;

use App\Services\Marketing\FacebookConversionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TrackFacebookConversionEvent implements ShouldQueue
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
    public function handle(FacebookConversionService $facebookService): void
    {
        \Illuminate\Support\Facades\Log::info('Facebook Job Started', [
            'event_name' => $this->eventName,
            'event_id' => $this->payload['event_id'] ?? null,
        ]);

        $facebookService->track($this->eventName, $this->payload);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        \Illuminate\Support\Facades\Log::error('Facebook Conversion tracking failed', [
            'event_name' => $this->eventName,
            'error' => $exception->getMessage(),
        ]);
    }
}
