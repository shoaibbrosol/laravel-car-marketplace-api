<?php

declare(strict_types=1);

namespace App\Http\Resources\Client\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\VehicleModel */
final class VehicleModelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'detail_description' => $this->detail_description,
            'sort_order' => $this->sort_order,
            'is_default' => $this->is_default,
            'make' => new MakeResource($this->whenLoaded('make')),
            "sub_categories" => SubCategoryResource::collection($this->whenLoaded('subCategories')),
        ];
    }
}
