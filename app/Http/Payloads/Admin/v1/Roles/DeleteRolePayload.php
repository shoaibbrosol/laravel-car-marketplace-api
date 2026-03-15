<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Roles;

final readonly class DeleteRolePayload
{
    /**
     * @param array<int>|null $role_id Role IDs from the users table
     */
    public function __construct(
        public ?array $role_id = null,
    ) {}

    /**
     * Convert the payload to array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'role_id' => $this->role_id,
        ];
    }
}
