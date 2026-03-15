<?php

namespace App\Http\Resources\Admin\v1\Orders;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'order_number' => $this->order_number,
            'quantity' => $this->quantity,
            'sub_total' => $this->sub_total,
            'processing_fee' => $this->processing_fee,
            'discount' => $this->discount,
            'total_amount' => $this->total_amount,
            'settled_order' => $this->settled_order,
            'settled_amount' => $this->settled_amount,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'customer' => $this->whenLoaded('customer'),
            'order_items' => $this->whenLoaded('orderItems', function () {
                return $this->orderItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'order_id' => $item->order_id,
                        'subscription_product_id' => $item->subscription_product_id,
                        'objectable_type' => $item->objectable_type,
                        'objectable_id' => $item->objectable_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'sub_total' => $item->sub_total,
                        'discount' => $item->discount,
                        'total_amount' => $item->total_amount,
                        'subscription_product' => $item->relationLoaded('subscriptionProduct') ? $item->subscriptionProduct : null,
                        'objectable' => $item->relationLoaded('objectable') ? $item->objectable : null,
                    ];
                });
            }),
            'payment' => $this->whenLoaded('payment'),
            'payments' => $this->whenLoaded('payments'),
        ];
    }
}
