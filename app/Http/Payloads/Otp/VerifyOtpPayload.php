<?php

namespace App\Http\Payloads\Otp;

final readonly class VerifyOtpPayload
{
    public function __construct(
        public string $id = "",
        public string $type = "",
        public string $otp = "",
        public ?bool $is_forgot_password = false,
        public ?string $signup_type = '',
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'otp' => $this->otp,
            'is_forgot_password' => $this->is_forgot_password,
            'signup_type' => $this->signup_type
        ];
    }
}
