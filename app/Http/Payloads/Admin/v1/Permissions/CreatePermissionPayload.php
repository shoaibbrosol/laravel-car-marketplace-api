<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Permissions;

use App\Enums\Admin\v1\permissionStatus;

final readonly class CreatePermissionPayload
{
    /**
     * @param string $name Permission name (must be unique)
     * @param string|null $module_name Optional Permission module_name
     * @param string|null $sub_module_name Optional Permission sub_module_name
     * @param string $guard_name 
     * @param array<int>|null $roles Permission IDs from the roles table
     */
    public function __construct(
        public string $name,
        public ?string $title = null,
        public ?string $module_name = null,
        public ?string $sub_module_name = null,
        public string $guard_name = 'api',
        public ?bool $is_active = true,
        public ?bool $is_default = true,
        public string $sort_order,
        public ?array $roles = null
    ) {}

    /**
     * Convert the payload to an array for Permission creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        // Normalize Permission name
        $normalizedName = normalizeName($this->name);
        $normalizedName = $this->sub_module_name ? 
                        $this->sub_module_name . '.' . $normalizedName 
                        : $this->module_name . '.' . $normalizedName;

        return [
            'name'        => $normalizedName,
            'title'            => $this->name,
            'is_active' => $this->is_active,
            'is_default' => $this->is_active,
            'module_name' => $this->module_name,
            'sub_module_name' => $this->sub_module_name,
            'sort_order' => $this->sort_order,
            'guard_name'  => 'api', // Change to 'group' if using custom guard
        ];
    }

}