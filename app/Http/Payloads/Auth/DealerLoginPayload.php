<?php 

declare(strict_types=1);

namespace App\Http\Payloads\Auth;

final readonly class DealerLoginPayload {
    public function __construct(
        public int $dealer_id,
        public string $device_id
    ) {}

    public function toArray(): array
    {
        return [
            'dealer_id' => $this->dealer_id,
            'device_id' => $this->device_id
        ];
    }
}