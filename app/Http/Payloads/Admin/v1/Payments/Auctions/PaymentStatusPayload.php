<?php

namespace App\Http\Payloads\Admin\v1\Payments\Auctions;

use App\Enums\Admin\v1\CommonEnums;
use App\Enums\Admin\v1\PaymentMethods;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final readonly class PaymentStatusPayload
{
    /**
     * @param int $payment_id
     * @param int $id
     * @param string|null $status
     */
    public function __construct(
        public int $payment_id,
        public int $id,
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
            'payment_id' => $this->payment_id,
            'id' => $this->id,
            'status' => $this->status,
        ];
    }
}
