<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Roles;

use App\Http\Payloads\Admin\v1\Roles\UpdateRolePayload;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

final readonly class UpdateRoleAction
{
    public function handle(UpdateRolePayload $payload): ?Role
    {
        return DB::transaction(function () use ($payload) {
            // Find existing role
            $role = Role::findOrFail($payload->id);

            // Update role attributes
            $role->update($payload->toArray());

            activity()
                ->performedOn($role)
                ->causedBy(auth()->user())
                ->useLog('role_updated')
                ->withProperties(['method' => 'role_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has updated the role: ' . $role->name);

            // Sync permissions if any
            $role->syncPermissions($payload->permissions);
            return $role->load('permissions');
        });
    }
}
