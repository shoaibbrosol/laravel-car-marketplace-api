<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Permissions;

use App\Models\Permission;

class UpdatePermissionActiveAction
{
    public function execute(Permission $role, bool $isActive): bool
    {
        return $role->update(['is_active' => $isActive]);
    }
}
