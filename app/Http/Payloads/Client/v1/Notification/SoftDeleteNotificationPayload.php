<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Notification;

final readonly class SoftDeleteNotificationPayload
{
    public function __construct(
        public array $notification_ids,
        public ?bool $force = false,
    ) {}
}
