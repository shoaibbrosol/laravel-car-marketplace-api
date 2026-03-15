<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Roles;

use App\Http\Payloads\Admin\v1\Roles\CreateRolePayload;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\RoleAlreadyExists;

final readonly class CreateRoleAction
{
    public function handle(CreateRolePayload $payload): Role
    {
        try {
            return DB::transaction(function () use ($payload) {

                // Create role
                $role = Role::create($payload->toArray());

                activity()
                    ->performedOn($role)
                    ->causedBy(auth()->user())
                    ->useLog('role_created')
                    ->withProperties(['method' => 'role_created', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has created a new role ' . $role->name);

                    // Assign permissions if any
                $role->syncPermissions($payload->permissions);
                return $role->load('permissions');
            });
        } catch (RoleAlreadyExists $e) {
            throw ValidationException::withMessages([
                'name' => ['A role with this name already exists.'],
            ]);
        }
    }
}
