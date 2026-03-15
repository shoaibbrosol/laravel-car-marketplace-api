<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Roles;

use App\Enums\Admin\v1\RoleStatus;

final readonly class CreateRolePayload
{
    /**
     * @param string $name Role name (must be unique)
     * @param string|null $description Optional role description
     * @param boolean $is_active 
     * @param string $guard_name Role guard_name 
     * @param array<int>|null $permissions Permission IDs from the permissions table
     */
    public function __construct(
        public string $name,
        public ?string $description = null,
        public ?string $title = null,
        public ?bool $is_active = true,
        public ?bool $is_default = false,
        public ?string $sort_order = '',
        public string $guard_name = 'api',
        public ?array $permissions = null
    ) {}

    /**
     * Convert the payload to an array for Role creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        // Normalize role name
        $normalizedName = normalizeName($this->name);

        return [
            'name'        => $normalizedName,
            'description' => $this->description,
            'title'       => $this->name,
            'is_active'   => $this->is_active,
            'is_default'  => $this->is_default,
            'sort_order'  => $this->sort_order,
            'guard_name'  => 'api', // Change to 'group' if using custom guard
        ];
    }

}