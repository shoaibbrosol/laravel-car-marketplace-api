<?php

namespace App\Http\Resources\Client\v1\PlanEntitlements;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Client\v1\SubscriptionProducts\SubscriptionProductResource;

class PlanEntitlementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'PlanEntitlements',
            'attributes' => [
                'monthly_unit' => $this->resource->monthly_unit,
                'validity_date' => $this->resource->validity_date,
                'rebate_allowed' => $this->resource->rebate_allowed,
                'priority_level' => $this->resource->priority_level,
            ],
            'relationships' => [
                'product' => [
                    'data' => new SubscriptionProductResource($this->whenLoaded('product')),
                ],
            ],
        ];
    }
}
