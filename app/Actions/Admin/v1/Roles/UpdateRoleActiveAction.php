<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Roles;

use App\Models\Role;

class UpdateRoleActiveAction
{
    public function execute(Role $role, bool $isActive): bool
    {

        $updated = $role->update(['is_active' => $isActive]);

        if ($updated) {
            
            activity()
                ->performedOn($role)
                ->causedBy(auth()->user())
                ->useLog('role_updated')
                ->withProperties(['method' => $isActive ? 'role_activated' : 'role_deactivated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has ' . ($isActive ? 'activated' : 'deactivated') . ' the role: ' . $role->name);
        }
        return $updated;

    }
}
