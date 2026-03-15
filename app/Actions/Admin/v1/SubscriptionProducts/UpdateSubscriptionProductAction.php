<?php

namespace App\Actions\Admin\v1\SubscriptionProducts;

use App\Models\SubscriptionProduct;
use App\Http\Payloads\Admin\v1\SubscriptionProducts\UpdateSubscriptionProductPayload;

final class UpdateSubscriptionProductAction
{
    public function handle(SubscriptionProduct $product, UpdateSubscriptionProductPayload $payload): SubscriptionProduct
    {
        $data = array_filter($payload->data, static fn($value) => $value !== null);

        $product->update($data);

        return $product->fresh();
    }
}
