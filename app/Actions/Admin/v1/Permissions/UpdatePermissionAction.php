<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Permissions;

use App\Http\Payloads\Admin\v1\Permissions\UpdatePermissionPayload;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

final readonly class UpdatePermissionAction
{
    public function handle(UpdatePermissionPayload $payload): ?Permission
    {
        return DB::transaction(function () use ($payload) {
            // Find existing Permission
            $permission = Permission::findOrFail($payload->id);

            // Update Permission attributes
            $permission->update($payload->toArray());

            // Sync roles if any
            if (!empty($payload->roles)) {
                $permission->syncRoles($payload->roles);
            }

            return $permission->load('roles');
        });
    }
}
