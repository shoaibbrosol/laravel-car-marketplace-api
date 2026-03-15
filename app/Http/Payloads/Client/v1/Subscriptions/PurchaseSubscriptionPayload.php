<?php

namespace App\Http\Payloads\Client\v1\Subscriptions;

final readonly class PurchaseSubscriptionPayload
{
    public function __construct(
        public int $planId,
        public ?int $numberOfCycle = null,
    ) {}
}
