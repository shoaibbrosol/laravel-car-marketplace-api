<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Subscriptions;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $requestedFields = collect(explode(',', $request->query('fields', '')))
            ->filter()
            ->map(fn($field) => trim($field))
            ->filter()
            ->values();

        $includeAllFields = $requestedFields->contains(fn($field) => '*' === $field);

        if ($includeAllFields) {
            $attributes = collect($this->resource->toArray());
        } else {
            $defaultFields = collect([
                'id' => $this->resource->id,
                'plan_id' => $this->resource->plan_id,
                'tag_line' => $this->resource->tag_line,
                'description' => $this->resource->description,
                'status' => $this->resource->status,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'start_date' => $this->resource->start_date,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
            ]);
            $attributes = $requestedFields->isNotEmpty()
                ? $defaultFields->only($requestedFields)
                : $defaultFields;
        }

        return [
            'id' => (string) $this->resource->id,
            'type' => 'Subscription',
            'attributes' => $attributes,
            'relationships' => [
                'plan' => $this->resource->plan,
                'user' => $this->resource->user,
                'order' => $this->resource->order,
                'entitlements' => $this->resource->entitlements,
            ],
        ];
    }
}
