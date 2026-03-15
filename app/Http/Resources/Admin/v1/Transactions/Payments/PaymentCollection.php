<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Transactions\Payments;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PaymentCollection extends ResourceCollection
{
    public $collects = PaymentResource::class;

    public function toArray($request): array
    {
        $availableStatuses = (array) $request->attributes->get('available_statuses', []);
        $kpis = (array) $request->attributes->get('kpis', []);

        return [
            'data' => $this->collection,
            'meta' => [
                'total' => $this->total(),
                'count' => $this->count(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'total_pages' => $this->lastPage(),
                'available_statuses' => $availableStatuses,
                'kpis' => $kpis,
            ],
        ];
    }
}
