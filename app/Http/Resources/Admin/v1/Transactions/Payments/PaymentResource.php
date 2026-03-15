<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Transactions\Payments;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $order = $this->relationLoaded('order') ? $this->order : null;
        $customer = $order && $order->relationLoaded('customer') ? $order->customer : null;

        return [
            'id' => $this->id,
            'order_number' => $order?->order_number,
            'customer_contact' => $customer ? [
                'name' => $customer->name,
                'phone' => $customer->phone_number,
                'email' => $customer->email,
            ] : null,
            'payment_method' => $this->relationLoaded('paymentGateway') ? $this->paymentGateway?->name : null,
            'transaction_number' => $this->transaction_number,
            'amount' => $this->amount,
            'status' => $this->status,
            'status_timeline' => $this->whenLoaded('activities', function () {
                return $this->activities
                    ->values()
                    ->map(static fn ($activity) => [
                        'id' => $activity->id,
                        'created_at' => $activity->created_at,
                        'old_status' => data_get($activity->properties, 'old_status'),
                        'new_status' => data_get($activity->properties, 'new_status'),
                        'method' => data_get($activity->properties, 'method'),
                        'order_id' => data_get($activity->properties, 'order_id'),
                        'description' => $activity->description,
                        'causer_id' => $activity->causer_id,
                    ])
                    ->all();
            }),
            'due_date' => data_get($this->meta, 'due_date'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'attachments' => $this->whenLoaded('medias'),
        ];
    }
}
