<?php

namespace App\Http\Resources\Client\v1\Modules;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModuleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'Modules',
            'attributes' => [
                'name' => $this->resource->name,
                'code' => $this->resource->code,
                'category' => $this->resource->category,
            ],
        ];
    }
}
