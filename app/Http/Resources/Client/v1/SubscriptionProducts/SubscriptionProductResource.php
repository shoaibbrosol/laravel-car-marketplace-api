<?php

namespace App\Http\Resources\Client\v1\SubscriptionProducts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Client\v1\Modules\ModuleResource;

class SubscriptionProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'SubscriptionProducts',
            'attributes' => [
                'name' => $this->resource->name,
                'code' => $this->resource->code,
                'type' => $this->resource->type,
                'price' => $this->resource->price,
                'duration' => $this->resource->duration,
                'is_featured' => $this->resource->is_featured,
            ],
            'relationships' => [
                'module' => [
                    'data' => new ModuleResource($this->whenLoaded('module')),
                ],
            ],
        ];
    }
}
