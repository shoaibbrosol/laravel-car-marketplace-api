<?php

namespace App\Http\Payloads\Admin\v1\Payments;

final readonly class GetOrderDetailsPayload
{
    /**
     * @param int $order_id
     * @param string|null $status
     */
    public function __construct(
        public int $order_id,
        public string $module_type = '',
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
            'order_id' => $this->order_id,
            'module_type' => $this->module_type,
        ];
    }
}
