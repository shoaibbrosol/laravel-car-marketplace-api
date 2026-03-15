<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Models;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $requestedFields = collect(explode(',', $request->query('fields' , '')))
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
                'display_name' => $this->resource->display_name,
                'description' => $this->resource->description,
                'detail_description' => $this->resource->detail_description,
                'year' => $this->resource->year,
                'slug' => $this->resource->slug,
                'icon' => $this->resource->icon,
                'is_active' => $this->resource->is_active,
                'is_default' => $this->resource->is_default,
                'sort_order' => $this->resource->sort_order,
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
            'type' => 'Models',
            'attributes' => $attributes,
            'relationships' => [
                /* 'year' => [
                    'data' => $this->whenLoaded('year', fn () => [
                        'id' => $this->resource->year?->id,
                        'name' => $this->resource->year?->name,
                    ]),
                ], */
                'make' => [
                    'data' => $this->whenLoaded('make', fn () => [
                        'id' => $this->resource->make?->id,
                        'name' => $this->resource->make?->name,
                        'display_name' => $this->resource->make?->display_name,
                    ]),
                ],
                'variants' => [
                    'data' => $this->whenLoaded('variants', fn () => $this->resource->variants->map(fn ($variant) => [
                        'id' => $variant->id,
                        'name' => $variant->name,
                        'display_name' => $variant->display_name,
                        'price' => $variant->price,
                        'currency' => $variant->currency,
                    ])),
                ],
                'sub_categories' => [
                    'data' => $this->whenLoaded('subCategories', fn () => $this->resource->subCategories->map(fn ($sc) => [
                        'id' => $sc->id,
                        'name' => $sc->name,
                        'display_name' => $sc->display_name,
                    ])),
                ],
                'medias' => [
                    'data' => $this->whenLoaded('medias', fn () => $this->resource->medias->map(fn ($media) => [
                        'id' => $media->id,
                        'name' => $media->name,
                        'path' => $media->path,
                        'type' => $media->type,
                        'display_name' => $media->display_name,
                        'icon' => $media->icon,
                        'is_active' => $media->is_active,
                        'is_default' => $media->is_default,
                        'sort_order' => $media->sort_order,
                        'is_thumbnail' => $media->is_thumbnail,
                    ])),
                ],
            ],
            'links' => [
                'self' => route('admin-v1:models:show', $this->resource),
            ],
        ];
    }
}
