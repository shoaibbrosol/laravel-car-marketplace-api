<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Permissions;

use App\Http\Payloads\Admin\v1\Permissions\DeletePermissionPayload;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

final readonly class DeletePermissionAction
{
    public function handle(DeletePermissionPayload $payload): Permission|Collection|null
    {
        $permissionIds = (array) $payload->permission_id;

        return DB::transaction(function () use ($permissionIds) {
            $permissions = Permission::whereIn('id', $permissionIds)->get();

            foreach ($permissions as $permission) {
                $permission->delete(); // Observer handles related models
                activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->useLog('permission_deleted')
                ->withProperties(['method' => 'permission_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' has deleted a permission.');
            }

            // Return all deleted permissions with roles
            $permissions->load('roles');

            return count($permissionIds) === 1
            ? $permissions->first()
            : $permissions;
        });
    }
}
