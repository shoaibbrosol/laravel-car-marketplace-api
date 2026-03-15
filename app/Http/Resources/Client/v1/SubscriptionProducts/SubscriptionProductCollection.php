<?php

namespace App\Http\Resources\Client\v1\SubscriptionProducts;

use Illuminate\Http\Resources\Json\ResourceCollection;

class SubscriptionProductCollection extends ResourceCollection
{
    public $collects = SubscriptionProductResource::class;

    public function toArray($request): array
    {
        return [
            'data' => $this->collection,
            'meta' => [
                'total' => $this->total(),
                'count' => $this->count(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'total_pages' => $this->lastPage(),
            ],
        ];
    }
}
