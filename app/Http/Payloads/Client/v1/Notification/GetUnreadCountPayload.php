<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Notification;

final readonly class GetUnreadCountPayload
{
    public function __construct(
        public int $user_id,
        public ?string $type,
    ) {}
}