<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Brands;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;

class BrandResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Parse the 'fields' parameter from the query string
        $requestedFields = collect(explode(',', $request->query('fields', '')))
            ->filter()
            ->map(fn($field) => trim($field))
            ->filter()
            ->values();

        // Check for "*" in fields query
        $includeAllFields = $requestedFields->contains(fn($field) => $field === '*');

        if ($includeAllFields) {
            $attributes = collect($this->resource->toArray());
        } else {
            // Default fields to include
            $defaultFields = [
                'id',
                'name',
                'display_name',
                'description',
                'slug',
                /* 'logo',
                'banner', */
                'status',
                'is_active',
                'is_featured',
                'is_default',
                'sort_order',
                'created_at',
                'updated_at',
                'deleted_at',
            ];

            // Only include requested fields that exist in the model
            $attributes = collect($this->resource->toArray())
                ->only(
                    $requestedFields->isNotEmpty() 
                        ? $requestedFields->filter(fn($field) => in_array($field, $defaultFields))->toArray()
                        : $defaultFields
                );
        }

        return [
            'id' => (string) $this->resource->id,
            'type' => 'Brands',
            'attributes' => $attributes,
            'relationships' => [
                'subcategories' => [
                    'data' => SubCategoryResource::collection($this->whenLoaded('subCategories')),
                ],
            ],
            'links' => [
                'self' => route('admin-v1:brands:show', $this->resource),
            ],
        ];
    }
}
