<?php

namespace App\Http\Resources\Admin\v1\Modules;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\SubscriptionProducts\SubscriptionProductResource;

class ModuleResource extends JsonResource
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
                'description' => $this->resource->description,
                'code' => $this->resource->code,
                'category' => $this->resource->category,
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
            'type' => 'Modules',
            'attributes' => $attributes,
            'relationships' => [
                'products' => [
                    'data' => SubscriptionProductResource::collection($this->whenLoaded('products')),
                ],
            ],
        ];
    }
}
