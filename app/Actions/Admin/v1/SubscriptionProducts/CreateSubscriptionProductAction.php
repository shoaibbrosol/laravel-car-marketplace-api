<?php

namespace App\Actions\Admin\v1\SubscriptionProducts;

use App\Models\SubscriptionProduct;
use App\Http\Payloads\Admin\v1\SubscriptionProducts\CreateSubscriptionProductPayload;

final class CreateSubscriptionProductAction
{
    public function handle(CreateSubscriptionProductPayload $payload): SubscriptionProduct
    {
        return SubscriptionProduct::create([
            'module_id' => $payload->moduleId,
            'name' => $payload->name,
            'code' => $payload->code,
            'slug' => $payload->slug,
            'objectable_type' => $payload->objectableType,
            'type' => $payload->type,
            'price' => $payload->price,
            'discount' => $payload->discount,
            'total' => $payload->total,
            'quantity' => $payload->quantity,
            'meta' => $payload->meta,
            'duration' => $payload->duration,
            'priority_level' => $payload->priorityLevel,
            'is_featured' => $payload->isFeatured,
            'status' => $payload->status,
        ]);
    }
}
