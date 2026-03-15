<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Roles;

use App\Enums\Admin\v1\RoleStatus;

final readonly class UpdateRolePayload
{
    /**
     * @param string $name Role name (must be unique)
     * @param string|null $description Optional role description
     * @param string $guard_name Role guard_name 
     * @param array<int>|null $permissions Permission IDs from the permissions table
     */
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description = null,
        public ?string $title = null,
        public ?bool $is_active = true,
        public ?bool $is_default = false,
        public ?string $sort_order = '',
        public string $guard_name = 'api',
        public ?array $permissions = []
    ) {}

    /**
     * Convert the payload to an array for Role creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        // Normalize role name
        $normalizedName = $this->normalizeName($this->name);

        return [
            'id'       => $this->id,
            'name'        => $normalizedName,
            'description' => $this->description,
            'title'       => $this->name,
            'is_active' => $this->is_active,
            'is_default'  => $this->is_default,
            'sort_order' => $this->sort_order,
            'guard_name'  => 'api', 
        ];
    }

    /**
     * Normalize role name: 
     * - lowercase
     * - replace spaces & special characters with -
     *
     * @param string $name
     * @return string
     */
    private function normalizeName(string $name): string
    {
        // Convert to lowercase
        $name = mb_strtolower($name);

        // Replace spaces with -
        $name = str_replace(' ', '-', $name);

        // Replace any non-alphanumeric character with -
        $name = preg_replace('/[^a-z0-9\-]+/', '-', $name);

        // Replace multiple consecutive - with single -
        $name = preg_replace('/-+/', '-', $name);

        // Trim - from start and end
        return trim($name, '-');
    }
}