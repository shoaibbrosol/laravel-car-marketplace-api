<?php

namespace App\Http\Resources\Admin\v1\Payments\Auction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuctionOrderCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $order = $this->resource;
        $attributes = [
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'chassis_number' => $this->chassis_number,
            'order_number' => $this->order_number,
            'by_quota' => $this->is_quota,
        ];
        return [

            'attributes' => $attributes,
            'medias' => $this->whenLoaded('medias', function () use ($order) {
                $medias = $order->medias->sortBy('sort_order');
                $returned_medias = [];
                foreach ($medias as $key => $media) {
                    $returned_medias[$key] = [
                        'id' => (string) $media->id,
                        'name' => $media->display_name,
                        'type' => $media->type,
                        'thumbnail_url' => $media->is_thumbnail ? $media->path : null,
                        'image_url' => !$media->is_thumbnail ? $media->path : null,
                        'sort_order' => $media->sort_order,
                    ];
                }
                return $returned_medias;
            }),
            'order' => $this->whenLoaded('order_item', function () use ($order) {
                return [
                    'order_status' => $order->order_item->order->status,
                    'transaction_number' => $order->order_item->order->payments->first()?->transaction_number,
                    'payment_method' => $order->order_item->order->payments->first()?->paymentGateway?->name
                ];
            }),
        ];
    }
}
