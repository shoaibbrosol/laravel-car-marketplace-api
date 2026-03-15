<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Attributes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;
use App\Http\Resources\Admin\v1\AttributeValues\AttributeValueResource;


/** @mixin \App\Models\Attribute */
class AttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Parse 'fields' from query
        $requestedFields = collect(explode(',', $request->query('fields', '')))
            ->filter()
            ->map(fn ($field) => trim($field))
            ->filter()
            ->values();

        // Support wildcard
        $includeAll = $requestedFields->contains(fn ($f) => $f === '*');

        if ($includeAll) {
            $attributes = collect($this->resource->toArray());
        } else {
            $default = collect([
                'id' => $this->resource->id,
                'ulid' => $this->resource->ulid,
                'name' => $this->resource->name,
                'slug' => $this->resource->slug,
                'type' => $this->resource->type,
                'section_type' => $this->resource->section_type,
                'engine_type_excluded' => $this->resource->engine_type_excluded,
                'input_type' => $this->resource->input_type,
                'field_length' => $this->resource->field_length,
                'is_required' => (bool) $this->resource->is_required,
                'is_active' => (bool) $this->resource->is_active,
                'is_default' => (bool) $this->resource->is_default,
                'sort_order' => (int) $this->resource->sort_order,
                'icon' => $this->resource->icon,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
            ]);
            $attributes = $requestedFields->isNotEmpty()
                ? $default->only($requestedFields)
                : $default;
        }

        return [
            'id' => (string) $this->resource->id,
            'type' => 'attributes',
            'attributes' => $attributes,
            'relationships' => [
                'subcategories' => [
                    'data' => SubCategoryResource::collection($this->whenLoaded('subCategories')),
                ],
                'attribute_values' => [
                    'data' => AttributeValueResource::collection($this->whenLoaded('attributeValues')),
                ],
            ],
            'links' => [
                'self' => null, // No explicit show route defined for attributes
            ],
        ];
    }
}
