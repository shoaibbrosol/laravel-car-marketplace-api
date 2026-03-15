<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Auctions;

final readonly class GetAuctionDetailPayload {
    public function __construct(
        public string $auction_id,
        public string $chassis_number,
        public string $lot_id,
    )
    {}

     /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'auction_id' => $this->auction_id,
            'chassis_number' => $this->chassis_number,
            'lot_id' => $this->lot_id,
        ];
    }
}