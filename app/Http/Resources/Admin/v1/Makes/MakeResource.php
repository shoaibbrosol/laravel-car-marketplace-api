<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Makes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MakeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'Makes',
            'attributes' => [
                'id' => $this->resource->id,
                'name' => $this->resource->name,
                'display_name' => $this->resource->display_name,
                'slug' => $this->resource->slug,
                'icon' => $this->resource->icon,
                'is_active' => $this->resource->is_active,
                'is_default' => $this->resource->is_default,
                'sort_order' => $this->resource->sort_order,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
                'image' => optional($this->resource->media)->path,
                'media_id' => optional($this->resource->media)->id
            ],
            'relationships' => [
                'subCategories' => [
                    'data' => $this->whenLoaded('subCategories', fn () => $this->resource->subCategories->map(fn ($sc) => [
                        'id' => $sc->id,
                        'name' => $sc->name,
                        'display_name' => $sc->display_name,
                    ])),
                ],
                'vehicleModels' => [
                    'data' => $this->whenLoaded('vehicleModels', fn () => $this->resource->vehicleModels->map(fn ($m) => [
                        'id' => $m->id,
                        'name' => $m->name,
                        'display_name' => $m->display_name,
                        'slug' => $m->slug,
                    ])),
                ],
                'medias' => $this->whenLoaded(
                    'medias',
                    fn() =>
                    $this->resource->medias
                ),
            ],
            'links' => [
                'self' => route('admin-v1:makes:show', $this->resource),
            ],
        ];
    }
}
