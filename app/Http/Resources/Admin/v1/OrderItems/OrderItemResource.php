<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\OrderItems;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $status = $this->status;
        if (null === $status || '' === (string) $status) {
            $status = data_get($this->meta_data, 'status');
        }

        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'subscription_product_id' => $this->subscription_product_id,
            'objectable_type' => $this->objectable_type,
            'objectable_id' => $this->objectable_id,
            'quantity' => $this->quantity,
            'order_number' => $this->relationLoaded('order') ? $this->order?->order_number : null,
            'item_name' => $this->relationLoaded('subscriptionProduct') ? $this->subscriptionProduct?->name : null,
            'price' => $this->price,
            'sub_total' => $this->sub_total,
            'discount' => $this->discount,
            'total_amount' => $this->total_amount,
            'meta_data' => $this->meta_data,
            'status' => $status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
