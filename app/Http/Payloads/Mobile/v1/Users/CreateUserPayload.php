<?php

declare(strict_types=1);

namespace App\Http\Payloads\Mobile\v1\Users;

final readonly class CreateUserPayload
{
    public function __construct(
        
        public string $name,
        public ?string $email = null, 
        public ?string $password = null, 
        public array $roles = [],
        public ?string $phone_number = null,
        public ?bool $is_active = true,
        public ?int $sort_order = 0,
        public ?string $device_id = null,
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
            'name'         => $this->name,
            'email'        => $this->email,
            'password'     => $this->password,
            'is_active'    => $this->is_active,
            'phone_number' => $this->phone_number,
            'roles'        => $this->roles,
            'sort_order'   => $this->sort_order,
            'device_id'   => $this->device_id,
            'device_token'   => $this->device_token,
            'platform'   => $this->platform,
        ];
    }
}
