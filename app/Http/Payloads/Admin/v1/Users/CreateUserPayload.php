<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Users;

use App\Enums\Admin\v1\UserStatus;
use App\Enums\Admin\v1\UserRole;

final readonly class CreateUserPayload
{
    public function __construct(
        
        public string $name,
        public ?string $email = null, 
        public ?string $password = null, 
        public array $roles = [],
        public ?string $phone_number,
        public ?bool $is_active = true,
        public ?int $sort_order = 0,
        public ?string $signup_type = 'email',
        public ?bool $receive_marketing_emails = false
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
            'signup_type'  => $this->signup_type,
            'receive_marketing_emails'  => $this->receive_marketing_emails,
        ];
    }
}
