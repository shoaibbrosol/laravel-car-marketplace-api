<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Auctions;

final readonly class GetChassisListPayload {
    public function __construct(
        public string $chassis_number,
    )
    {}

     /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'chassis_number' => $this->chassis_number
        ];
    }
}