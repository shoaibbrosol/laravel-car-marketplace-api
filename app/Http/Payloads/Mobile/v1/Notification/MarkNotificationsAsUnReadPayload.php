<?php

declare(strict_types=1);

namespace App\Http\Payloads\Mobile\v1\Notification;

final readonly class MarkNotificationsAsUnReadPayload
{
    public function __construct(
        public int $user_id,
        public array $notification_ids,
        public ?string $type = null,
        public ?int $mark_older_than = null,
    ) {}
}