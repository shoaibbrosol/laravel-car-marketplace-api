<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Permissions;

use App\Http\Payloads\Admin\v1\Permissions\CreatePermissionPayload;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

final readonly class CreatePermissionAction
{
    public function handle(CreatePermissionPayload $payload): Permission
    {
        return DB::transaction(function () use ($payload) {

        // Create Permission
        $permission = Permission::create($payload->toArray());

        // Assign roles if any
         if (!empty($payload->roles)) {
                $permission->syncRoles($payload->roles); 
            }

        return $permission->load('roles');

        });

    }
}
