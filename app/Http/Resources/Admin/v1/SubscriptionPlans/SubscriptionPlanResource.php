<?php

namespace App\Http\Resources\Admin\v1\SubscriptionPlans;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\PlanEntitlements\PlanEntitlementResource;

class SubscriptionPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $requestedFields = collect(explode(',', $request->query('fields', '')))
            ->filter()
            ->map(fn($field) => trim($field))
            ->filter()
            ->values();

        $includeAllFields = $requestedFields->contains(fn($field) => $field === '*');

        if ($includeAllFields) {
            $attributes = collect($this->resource->toArray());
        } else {
            $defaultFields = collect([
                'id' => $this->resource->id,
                'name' => $this->resource->name,
                'code' => $this->resource->code,
                'tag_line' => $this->resource->tag_line,
                'description' => $this->resource->description,
                'status' => $this->resource->status,
                'billing_cycle_days' => $this->resource->billing_cycle_days,
                'billing_cycle_human' => $this->resource->billing_cycle_human,
                'number_of_cycle' => $this->resource->number_of_cycle,
                'price_per_cycle' => $this->resource->price_per_cycle,
                'total_price' => $this->resource->total_price,
                'total_order_price' => $this->resource->total_order_price,
                'total_duration_days' => $this->resource->total_duration_days,
                'auto_refund' => $this->resource->auto_refund,
                'discount' => $this->resource->discount,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
            ]);
            $attributes = $requestedFields->isNotEmpty()
                ? $defaultFields->only($requestedFields)
                : $defaultFields;
        }

        return [
            'id' => (string) $this->resource->id,
            'type' => 'SubscriptionPlans',
            'attributes' => $attributes,
            'relationships' => [
                'entitlements' => [
                    'data' => PlanEntitlementResource::collection($this->whenLoaded('entitlements')),
                ],
            ],
        ];
    }
}
