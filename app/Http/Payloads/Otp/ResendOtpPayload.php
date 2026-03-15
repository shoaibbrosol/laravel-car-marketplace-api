<?php

namespace App\Http\Payloads\Otp;

final readonly class ResendOtpPayload
{
    public function __construct(
        public string $id = "",
        public string $type = "",
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
        ];
    }
}
