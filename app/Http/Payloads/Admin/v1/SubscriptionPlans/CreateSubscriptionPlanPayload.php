<?php

namespace App\Http\Payloads\Admin\v1\SubscriptionPlans;

final readonly class CreateSubscriptionPlanPayload
{
    public function __construct(
        public string $name,
        public string $code,
        public ?string $tagLine,
        public ?string $description,
        public int $billingCycleDays,
        public int $numberOfCycle = 1,
        public float $pricePerCycle,
        public bool $autoRefund = false,
        public float $discount = 0,
        public array $entitlements = [],
    ) {}
}
