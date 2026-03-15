<?php

namespace App\Http\Resources\Admin\v1\Departments;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\Categories\CategoryResource;

class DepartmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'type' => 'departments',
            'attributes' => collect($this->resource->getAttributes())
            ->mapWithKeys(fn($value, $key) => [$key => $this->resource->{$key}])
            ->toArray(),
            'relationships' => [
                'categories' => [
                    'data' => CategoryResource::collection($this->whenLoaded('categories')),
                ],

            ],
            'links' => [
                'self' => route('admin-v1:categories:show', $this->resource),
                // 'self' => route('v1:departments:show', $this->resource),
            ],
        ];
    }
}
