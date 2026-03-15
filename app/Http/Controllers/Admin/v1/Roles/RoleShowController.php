<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Roles;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Roles\RoleResource;

final class RoleShowController
{
    /**
     * Handle the incoming request to show a role.
     */
    public function __invoke(Request $request, Role $role): RoleResource
    {
        $role->load(['users', 'permissions']); 
        return new RoleResource($role);
    }
}