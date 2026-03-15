<?php

namespace App\Http\Resources\Admin\v1\Categories;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\SubCategories\SubCategoryResource;
use App\Http\Resources\Admin\v1\Departments\DepartmentResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Parse the 'fields' parameter from the query string
        $requestedFields = collect(explode(',', $request->query('fields' , '')))
            ->filter()
            ->map(fn($field) => trim($field))
            ->filter()
            ->values();

        // Check for "*" in fields query
        $includeAllFields = $requestedFields->contains(fn($field) => $field === '*');

        if ($includeAllFields) {
            $attributes = collect($this->resource->toArray());
        } else {
            $defaultFields = collect( [
                'id' => $this->resource->id,
                'name' => $this->resource->name,
                'subcategories_count' => $this->resource->subCategories()->count() ?? 0,
                'display_name' => $this->resource->display_name,
                'description' => $this->resource->description,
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
            'type' => 'Categories',
            'attributes' => $attributes,
            'relationships' => [
                'subcategories' => [
                    'data' => SubCategoryResource::collection($this->whenLoaded('subCategories')),
                ],
                 'department' => [
                     'data' =>  new DepartmentResource($this->whenLoaded('department')),
                 ],
            ],
            'links' => [
                'self' => route('admin-v1:categories:show', $this->resource),
            ],
        ];
    }
}
