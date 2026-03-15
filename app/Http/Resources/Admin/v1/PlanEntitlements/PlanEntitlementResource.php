<?php

namespace App\Http\Resources\Admin\v1\PlanEntitlements;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\SubscriptionProducts\SubscriptionProductResource;

class PlanEntitlementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'PlanEntitlements',
            'attributes' => [
                'product_id' => $this->resource->product_id,
                'plan_id' => $this->resource->plan_id,
                'monthly_unit' => $this->resource->monthly_unit,
                'validity_date' => $this->resource->validity_date,
                'rebate_allowed' => $this->resource->rebate_allowed,
                'priority_level' => $this->resource->priority_level,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
            ],
            'relationships' => [
                'product' => [
                    'data' => new SubscriptionProductResource($this->whenLoaded('product')),
                ],
            ],
        ];
    }
}
