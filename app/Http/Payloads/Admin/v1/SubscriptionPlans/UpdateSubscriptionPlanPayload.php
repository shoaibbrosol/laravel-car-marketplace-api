<?php

namespace App\Http\Payloads\Admin\v1\SubscriptionPlans;

final readonly class UpdateSubscriptionPlanPayload
{
    public function __construct(
        public ?string $name = null,
        public ?string $code = null,
        public ?string $tagLine = null,
        public ?string $description = null,
        public ?int $billingCycleDays = null,
        public ?int $numberOfCycle = null,
        public ?float $pricePerCycle = null,
        public ?bool $autoRefund = null,
        public ?float $discount = null,
        public ?array $entitlements = null,
    ) {}
}
