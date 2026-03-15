<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Models\Permission;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Permissions\PermissionResource;

final class ShowController
{
    /**
     * Handle the incoming request to show a Permission.
     */
    public function __invoke(Request $request, Permission $permission): PermissionResource
    {
        $permission->load(['users', 'roles']); 
        return new PermissionResource($permission);
    }
}