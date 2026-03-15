<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Permissions;

final readonly class UpdatePermissionPayload
{
    /**
     * @param string $name Permission name (must be unique)
     * @param string|null $module_name Optional Permission module_name
     * @param string $guard_name 
     * @param array<int>|null $roles Permission IDs from the roles table
     */
    public function __construct(
        public int $id,
        public ?string $name,
        public ?string $title,
        public ?string $module_name = null,
        public ?string $sub_module_name = null,
        public ?string $guard_name = 'api',
        public ?bool $is_active = true,
        public ?bool $is_default = false,
        public ?string $sort_order,
        public ?array $roles = null
    ) {}

    /**
     * Convert the payload to an array for Permission creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $normalizedName = normalizeName($this->name);
        $normalizedName = $this->sub_module_name ? 
                        $this->sub_module_name . '.' . $normalizedName 
                        : $this->module_name . '.' . $normalizedName;

        return [
            'id'    => $this->id,
            'name'        => $normalizedName,
            'title'        => $this->name,
            'is_active' => $this->is_active,
            'is_default' => $this->is_default,
            'module_name' => $this->module_name,
            'sub_module_name' => $this->sub_module_name,
            'sort_order' => $this->sort_order,
            'guard_name'  => 'api', // Change to 'group' if using custom guard
        ];
    }

}