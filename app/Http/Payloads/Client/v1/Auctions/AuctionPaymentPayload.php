<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Auctions;

final readonly class AuctionPaymentPayload {
    public function __construct(
        public string $auction_id = "",
        public string $order_id = "",
        public ?string $payment_method = "",
        public ?string $is_quota = "",
        public ?string $transaction_number = "",
        public ?string $cnic = "",
        public ?array $files = [],
    )
    {}

     /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'auction_id' => $this->auction_id,
            'order_id' => $this->order_id,
            'payment_method' => $this->payment_method,
            'is_quota' => $this->is_quota,
            'transaction_number' => $this->transaction_number,
            'files' => $this->files,
            'cnic' => $this->cnic
        ];
    }
}