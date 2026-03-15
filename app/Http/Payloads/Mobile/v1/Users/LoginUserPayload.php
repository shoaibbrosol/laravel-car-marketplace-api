<?php

declare(strict_types=1);

namespace App\Http\Payloads\Mobile\v1\Users;


final readonly class LoginUserPayload
{
    public function __construct(
        public ?string $email = null, 
        public ?string $password = null, 
        public ?string $device_id = null,
        public ?string $device_name = null,
        public ?string $phone_number = null,
        public ?string $device_token = null,
        public ?string $platform = null,
    ) {}

    /**
     * Convert the payload to an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'email'        => $this->email,
            'password'     => $this->password,
            'device_id'    => $this->device_id,
            'device_name'  => $this->device_name,
            'phone_number' => $this->phone_number,
            'device_token' => $this->device_token,
            'platform'     => $this->platform,
        ];
    }
}
