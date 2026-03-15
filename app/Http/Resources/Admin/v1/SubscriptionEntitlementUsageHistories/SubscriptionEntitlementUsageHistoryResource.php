<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\SubscriptionEntitlementUsageHistories;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionEntitlementUsageHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'SubscriptionEntitlementUsageHistory',
            'attributes' => [
                'user_id' => (int) $this->resource->user_id,
                'subscription_id' => (int) $this->resource->subscription_id,
                'subscription_entitlement_id' => $this->resource->subscription_entitlement_id !== null
                    ? (int) $this->resource->subscription_entitlement_id
                    : null,
                'product_id' => (int) $this->resource->product_id,
                'product_slug' => (string) $this->resource->product_slug,
                'quantity' => (int) $this->resource->quantity,
                'used_quantity_after' => $this->resource->used_quantity_after !== null
                    ? (int) $this->resource->used_quantity_after
                    : null,
                'remaining_quantity_after' => $this->resource->remaining_quantity_after !== null
                    ? (int) $this->resource->remaining_quantity_after
                    : null,
                'objectable_id' => $this->resource->objectable_id !== null
                    ? (int) $this->resource->objectable_id
                    : null,
                'objectable_type' => $this->resource->objectable_type,
                'meta' => $this->resource->meta,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
            ],
            'relationships' => [
                'user' => $this->whenLoaded('user'),
                'subscription' => $this->whenLoaded('subscription'),
                'subscription_entitlement' => $this->whenLoaded('subscriptionEntitlement'),
                'product' => $this->whenLoaded('product'),
            ],
        ];
    }
}
