<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Auctions;

final readonly class StoreAuctionPayload {
    public function __construct(
        public string $name,
        public string $email,
        public string $phone_number,
        public ?string $chassis_number = "",
        public ?string $auction_id = "",
        public ?string $lot_id = "",
        public ?string $seller_type = "individual"
    )
    {}

     /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'chassis_number' => $this->chassis_number,
            'auction_id' => $this->auction_id,
            'lot_id' => $this->lot_id,
            'seller_type' => $this->seller_type ?? 'individual',
        ];
    }
}