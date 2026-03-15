<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Users;


final readonly class LoginUserPayload
{
    public function __construct(
        public ?string $email = null, 
        public ?string $phone_number = null, 
        public ?string $signup_type = null, 
        public ?string $password = null, 
        public ?string $device_id = null,
        public ?string $device_name = null,
        public ?bool $remember_me = false,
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
            'phone_number' => $this->phone_number,
            'signup_type'  => $this->signup_type,
            'password'     => $this->password,
            'device_id'    => $this->device_id,
            'device_name'  => $this->device_name,
            'remember_me'  => $this->remember_me,
        ];
    }
}
