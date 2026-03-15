<?php

namespace App\Http\Resources\Admin\v1\SubscriptionProducts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\Modules\ModuleResource;

class SubscriptionProductResource extends JsonResource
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
                'module_id' => $this->resource->module_id,
                'name' => $this->resource->name,
                'code' => $this->resource->code,
                'slug' => $this->resource->slug,
                'objectable_type' => $this->resource->objectable_type,
                'type' => $this->resource->type,
                'price' => $this->resource->price,
                'is_rollover' => $this->resource->is_rollover,
                'discount' => $this->resource->discount,
                'total' => $this->resource->total,
                'quantity' => $this->resource->quantity,
                'meta' => $this->resource->meta,
                'duration' => $this->resource->duration,
                'priority_level' => $this->resource->priority_level,
                'is_featured' => $this->resource->is_featured,
                'status' => $this->resource->status,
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
            'type' => 'SubscriptionProducts',
            'attributes' => $attributes,
            'relationships' => [
                'module' => [
                    'data' => new ModuleResource($this->whenLoaded('module')),
                ],
            ],
        ];
    }
}
