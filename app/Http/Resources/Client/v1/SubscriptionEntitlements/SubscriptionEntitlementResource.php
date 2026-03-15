<?php

namespace App\Http\Resources\Client\v1\SubscriptionEntitlements;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Client\v1\SubscriptionProducts\SubscriptionProductResource;

class SubscriptionEntitlementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'SubscriptionEntitlements',
            'attributes' => [
                'expiring_unit' => $this->resource->expiring_unit,
                'used_quantity' => $this->resource->used_quantity,
                'remaining_quantity' => $this->resource->remaining_quantity,
            ],
            'relationships' => [
                'product' => [
                    'data' => new SubscriptionProductResource($this->whenLoaded('product')),
                ],
            ],
        ];
    }
}
