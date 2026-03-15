<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Permissions;

use App\Models\Permission;

class UpdatePermissionDefaultAction
{
    public function execute(Permission $role, bool $isDefault): bool
    {
        return $role->update(['is_default' => $isDefault]);
    }
}
