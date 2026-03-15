<?php

namespace App\Http\Payloads\Admin\v1\SubscriptionProducts;

final readonly class CreateSubscriptionProductPayload
{
    public function __construct(
        public int $moduleId,
        public string $name,
        public string $code,
        public string $type,
        public float $price,
        public ?string $slug = null,
        public ?string $objectableType = null,
        public float $discount = 0,
        public float $total = 0,
        public int $quantity = 1,
        public ?array $meta = null,
        public ?string $duration = null,
        public int $priorityLevel = 0,
        public bool $isFeatured = false,
        public string $status = 'active',
    ) {}
}
