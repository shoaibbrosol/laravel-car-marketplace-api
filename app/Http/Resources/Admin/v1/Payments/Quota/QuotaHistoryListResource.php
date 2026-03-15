<?php

namespace App\Http\Resources\Admin\v1\Payments\Quota;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class QuotaHistoryListResource extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [];
        foreach ($this->collection as $key => $history) {
            $data[$key] = [
                'id' => $history->id,
                'user_id' => $history->quota->user_id,
                'payment_id' => $history->transaction_number,
                'old_credit' => $history->old_credit,
                'new_credit' => $history->assigned_credit,
                'total' => $history->new_credit,
                'validity' => $history->validity,
                'payment_time' => $history->created_at
            ];
        }

        return [
            'data' => $data,
            'links' => [
                'next' => $this->nextPageUrl(),
                'prev' => $this->previousPageUrl(),
            ],
            'meta' => [
                'current_page' => $this->currentPage(),
                'per_page' => $this->perPage(),
                'has_more_pages' => $this->hasMorePages(),
                'last_page' => $this->lastPage(),
                'total' => $this->total(),
            ],
        ];
    }
}
