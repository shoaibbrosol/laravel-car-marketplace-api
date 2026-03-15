<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\ActivityLog;

use Carbon\Carbon;

final readonly class GetActivityLogPayload
{
    public function __construct(
        public string $model,
        public ?string $cursor = null,
        public ?int $per_page = 10,
        public ?int $causer_id = null,
        public ?string $event = null,
        public ?string $log_name = null,
        public ?string $start_date = null,
        public ?string $end_date = null,
        public ?string $search = null,
        public ?int $subject_id = null,
        public ?string $causer_type = null,
    ) {
        // Validate dates if provided
        if ($start_date) {
            Carbon::parse($start_date);
        }
        if ($end_date) {
            Carbon::parse($end_date);
        }
    }

    /**
     * Convert the payload to an array for Sort.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'model' => $this->model,
            'cursor' => $this->cursor,
            'per_page' => $this->per_page,
            'causer_id' => $this->causer_id,
            'event' => $this->event,
            'log_name' => $this->log_name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'search' => $this->search,
            'subject_id' => $this->subject_id,
            'causer_type' => $this->causer_type,
        ];
    }
}