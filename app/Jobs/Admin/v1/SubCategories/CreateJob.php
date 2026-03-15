<?php

namespace App\Jobs\Admin\v1\SubCategories;

use App\Models\SubCategory;
use Illuminate\Database\DatabaseManager;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Payloads\Admin\v1\SubCategories\CreatePayload;

class CreateJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly CreatePayload $payload,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(DatabaseManager $database): void
    {
        $database->transaction(
            callback: fn() => SubCategory::query()->create(
                attributes: $this->payload->toArray()
            ),
            attempts: 3
        );
    }
}
