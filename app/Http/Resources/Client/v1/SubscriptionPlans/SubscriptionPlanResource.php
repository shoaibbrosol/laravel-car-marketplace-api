<?php

namespace App\Http\Resources\Client\v1\SubscriptionPlans;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Client\v1\PlanEntitlements\PlanEntitlementResource;

class SubscriptionPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'SubscriptionPlans',
            'attributes' => [
                'name' => $this->resource->name,
                'code' => $this->resource->code,
                'tag_line' => $this->resource->tag_line,
                'description' => $this->resource->description,
                'billing_cycle_days' => $this->resource->billing_cycle_days,
                'billing_cycle_human' => $this->resource->billing_cycle_human,
                'number_of_cycle' => $this->resource->number_of_cycle,
                'price_per_cycle' => $this->resource->price_per_cycle,
                'discount' => $this->resource->discount,
                'total_price' => $this->resource->total_price,
                'total_order_price' => $this->resource->total_order_price,
                'total_duration_days' => $this->resource->total_duration_days,
                'created_at' => $this->resource->created_at,
            ],
            'relationships' => [
                'entitlements' => [
                    'data' => PlanEntitlementResource::collection($this->whenLoaded('entitlements')),
                ],
            ],
        ];
    }
}
