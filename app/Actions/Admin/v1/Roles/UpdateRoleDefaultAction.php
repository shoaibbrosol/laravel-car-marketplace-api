<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Roles;

use App\Models\Role;

class UpdateRoleDefaultAction
{
    public function execute(Role $role, bool $isDefault): bool
    {
        $updated = $role->update(['is_default' => $isDefault]);

        if ($updated) {
            
            activity()
                ->performedOn($role)
                ->causedBy(auth()->user())
                ->useLog('role_updated')
                ->withProperties([
                    'method' => $isDefault ? 'role_default_set' : 'role_default_unset', 
                    'status' => 'success'
                ])
                ->log(auth()->user()->name . ' has ' . ($isDefault ? 'set' : 'unset') . ' the role "' . $role->name . '" as default.');
        }
        return $updated;
    }
}
