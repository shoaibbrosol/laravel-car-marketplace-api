<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Auctions;

final readonly class UpdatePaymentPayload
{
    public function __construct(
        public string $auction_id = "",
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'auction_id' => $this->auction_id,
        ];
    }
}
