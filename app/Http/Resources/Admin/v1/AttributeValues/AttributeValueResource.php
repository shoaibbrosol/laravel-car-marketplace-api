<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\AttributeValues;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\Attributes\AttributeResource;

/** @mixin \App\Models\AttributeValue */
class AttributeValueResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $requested = collect(explode(',', (string) $request->query('fields', '')))
            ->filter()
            ->map(fn ($f) => trim($f))
            ->filter()
            ->values();

        $includeAll = $requested->contains(fn ($f) => $f === '*');

        if ($includeAll) {
            $attributes = collect($this->resource->toArray());
        } else {
            $default = collect([
                'id' => $this->resource->id,
                'ulid' => $this->resource->ulid,
                'attribute_id' => $this->resource->attribute_id,
                'name' => $this->resource->name,
                'slug' => $this->resource->slug,
                'value' => $this->resource->value,
                'sort_order' => (int) ($this->resource->sort_order ?? 0),
                'is_active' => (bool) ($this->resource->is_active ?? true),
                'is_default' => (bool) ($this->resource->is_default ?? false),
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
            ]);
            $attributes = $requested->isNotEmpty() ? $default->only($requested) : $default;
        }

        return [
            'id' => (string) $this->resource->id,
            'type' => 'AttributeValues',
            'attributes' => $attributes,
            'relationships' => [
                'attribute' => [
                    'data' => AttributeResource::make($this->whenLoaded('attribute')),
                ],
            ],
            'links' => [
                'self' => null,
            ],
        ];
    }
}
