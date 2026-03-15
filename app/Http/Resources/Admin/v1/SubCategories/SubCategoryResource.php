<?php

namespace App\Http\Resources\Admin\v1\SubCategories;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\Categories\CategoryResource;
use App\Http\Resources\Admin\v1\Makes\MakeResource;

class SubCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'sub_categories',
            'attributes' => [
                'id' => $this->resource->id,
                'name' => $this->resource->name,
                'description' => $this->resource->description,
                'slug' => $this->resource->slug,
                'icon' => $this->resource->icon,
                'is_active' => $this->resource->is_active,
                'is_default' => $this->resource->is_default,
                'sort_order' => $this->resource->sort_order,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
                'image' => optional($this->resource->media)->path,
                'media_id' => optional($this->resource->media)->id,
            ],
            'relationships' => [
                'category' => [
                    'data' => new CategoryResource($this->whenLoaded('category')),
                ],
                'makes' => [
                    'data' => MakeResource::collection($this->whenLoaded('makes')),
                ],
                'medias' => $this->whenLoaded(
                    'medias',
                    fn() =>
                    $this->resource->medias
                ),
            ],
            'links' => [
                'self' => route('admin-v1:sub_categories:show', $this->resource),
            ],
        ];
    }
}
