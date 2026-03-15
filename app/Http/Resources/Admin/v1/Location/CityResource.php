<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Location;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class CityResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'cities',
            'attributes' => [
                'id' => $this->resource->id,
                'name' => $this->resource->name,
                'slug' => $this->resource->slug,
                'is_active' => (bool) $this->resource->is_active,
                'is_default' => (bool) $this->resource->is_default,
                'sort_order' => (int) $this->resource->sort_order,
                'province_id' => (int) $this->resource->province_id,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
            ],
        ];
    }
}
