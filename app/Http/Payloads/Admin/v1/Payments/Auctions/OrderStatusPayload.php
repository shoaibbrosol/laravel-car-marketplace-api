<?php

namespace App\Http\Payloads\Admin\v1\Payments\Auctions;

final readonly class OrderStatusPayload
{
    /**
     * @param int $order_id
     * @param string|null $status
     */
    public function __construct(
        public int $id,
        public ?int $order_id,
        public ?string $status = null,
    ) {}

    /**
     * Convert the payload to an array for Permission creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        // Normalize Permission name
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'status' => $this->status,
        ];
    }
}
