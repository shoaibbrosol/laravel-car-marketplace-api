<?php

namespace App\Http\Payloads\Admin\v1\Payments\Auctions;


final readonly class AuctionMailPayload
{
    /**
     * @param int $id
     */
    public function __construct(
        public int $id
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
        ];
    }
}
