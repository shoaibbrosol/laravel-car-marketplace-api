<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\SubscriptionEntitlementUsageHistories;

use Illuminate\Http\Resources\Json\ResourceCollection;

class SubscriptionEntitlementUsageHistoryCollection extends ResourceCollection
{
    public $collects = SubscriptionEntitlementUsageHistoryResource::class;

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
