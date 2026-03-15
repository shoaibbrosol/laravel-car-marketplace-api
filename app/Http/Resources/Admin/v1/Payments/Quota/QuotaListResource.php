<?php

namespace App\Http\Resources\Admin\v1\Payments\Quota;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class QuotaListResource extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [];
        foreach ($this->collection as $key => $order) {
            $data[$key] = [
                'id' => $order->id,
                'name' => optional($order->user)->name,
                'email' => optional($order->user)->email,
                'phone_number' => optional($order->user)->phone_number,
                'user_id' => optional($order->user)->id,
                'credit' => $order->credit,
                'allocated_credit' => $order->allocated_credit,
                'validity' => $order->validity,
                'created_at' => $order->created_at,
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
