<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Promotions;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PromotionCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($promotion) {
                return new PromotionResource($promotion);
            }),
            'links' => [
                'self' => route('promotions.index'), // Assuming this is your route for fetching promotions
            ],
            'meta' => [
                'total' => $this->total(),
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
                'per_page' => $this->perPage(),
                'from' => $this->firstItem(),
                'to' => $this->lastItem(),
            ]
        ];
    }
}
