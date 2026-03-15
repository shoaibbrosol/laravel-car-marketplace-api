<?php

namespace App\Http\Payloads\Admin\v1\Subscriptions;

final readonly class UpdateSubscriptionPayload
{
    public function __construct(
        public int $user_id,
        public int $plan_id,
        public string $start_date,
        public string $end_date,
        public string $status,
        public ?bool $auto_renewal,
    ) {}
}
