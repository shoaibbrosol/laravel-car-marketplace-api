<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Subscriptions;

final readonly class ConsumeSubscriptionEntitlementPayload
{
    public function __construct(
        public string $productSlug,
        public int $quantity = 1,
        public ?int $objectableId = null,
    ) {}
}
