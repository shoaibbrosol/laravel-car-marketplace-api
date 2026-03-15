<?php

namespace App\Http\Resources\Client\v1\Subscriptions;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Client\v1\SubscriptionPlans\SubscriptionPlanResource;
use App\Http\Resources\Client\v1\SubscriptionEntitlements\SubscriptionEntitlementResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'Subscriptions',
            'attributes' => [
                'tag_line' => $this->resource->tag_line,
                'description' => $this->resource->description,
                'status' => $this->resource->status,
                'start_date' => $this->resource->start_date,
                'end_date' => $this->resource->end_date,
                'is_active' => $this->resource->isActive(),
                'created_at' => $this->resource->created_at,
            ],
            'relationships' => [
                'plan' => [
                    'data' => new SubscriptionPlanResource($this->whenLoaded('plan')),
                ],
                'entitlements' => [
                    'data' => SubscriptionEntitlementResource::collection($this->whenLoaded('entitlements')),
                ],
            ],
        ];
    }
}
