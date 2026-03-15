<?php

namespace App\Http\Payloads\Admin\v1\Payments;

final readonly class PaymentPayload
{
    /**
     * @param int $order_id
     * @param string|null $status
     */
    public function __construct(
        public int $order_id,
        public string $module_type = '',
        public string $payment_method = '',
        public ?string $phone_number = '',
        public ?string $cnic_number = '',
        public ?string $transaction_number = "",
        public ?array $files = [],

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
            'payment_method' => $this->payment_method,
            'phone_number' => $this->phone_number,
            'cnic_number' => $this->cnic_number,
            'transaction_number' => $this->transaction_number,
            'files' => $this->files,
        ];
    }
}
