<?php

declare(strict_types=1);

namespace App\Http\Payloads\Mobile\v1\Notification;

final readonly class GetNotificationsPayload
{
    public function __construct(
        public int $user_id,
        public ?bool $is_read = null,
        public ?string $type = null,
        public ?string $start_date = null,
        public ?string $end_date = null,
        public ?string $search = null,
        public string $sort_by = 'created_at',
        public string $sort_order = 'desc',
        public bool $include_stats = false,
        public bool $include_stats_filtered = false,
        public int $per_page = 10,
        public ?string $cursor = null,
    ) {}
}