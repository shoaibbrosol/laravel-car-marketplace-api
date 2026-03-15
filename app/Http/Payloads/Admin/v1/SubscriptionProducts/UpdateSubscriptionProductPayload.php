<?php

namespace App\Http\Payloads\Admin\v1\SubscriptionProducts;

final readonly class UpdateSubscriptionProductPayload
{
    public function __construct(
        public array $data = [],
    ) {}
}
