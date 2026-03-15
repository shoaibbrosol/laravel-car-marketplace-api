<?php

namespace App\Http\Resources\Mobile\v1\NewCars;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class VehicleModelCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => VehicleModelResource::collection($this->collection),
            'links' => [
                'next' => $this->nextPageUrl(),
                'prev' => $this->previousPageUrl(),
                'has_more' => $this->hasMorePages(),
            ],
            'meta' => [
                'total' => $this->total(),
                'current_page' => $this->currentPage(),
                'per_page' => $this->perPage(),
                'has_more_pages' => $this->hasMorePages(),
                'last_page'    => $this->lastPage(),
                'total' => $this->total(),
            ],
        ];
    }
}
