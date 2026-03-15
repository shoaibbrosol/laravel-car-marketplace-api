<?php

namespace App\Http\Resources\Client\v1\Subscriptions;

use Illuminate\Http\Resources\Json\ResourceCollection;

class SubscriptionCollection extends ResourceCollection
{
    public $collects = SubscriptionResource::class;

    public array $additionalMeta = [];

    public function __construct($resource, array $additionalMeta = [])
    {
        parent::__construct($resource);
        $this->additionalMeta = $additionalMeta;
    }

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
                ...$this->additionalMeta,
            ],
        ];
    }
}
