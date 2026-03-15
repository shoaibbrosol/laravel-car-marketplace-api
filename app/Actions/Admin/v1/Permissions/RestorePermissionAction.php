<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Permissions;

use App\Http\Payloads\Admin\v1\Permissions\DeletePermissionPayload;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use App\Helpers\RestoreHelper;

final readonly class RestorePermissionAction
{
   public function handle(DeletePermissionPayload $payload): Permission|\Illuminate\Database\Eloquent\Collection|null
    {
        $restoredPermissions = collect();

        foreach ((array) $payload->permission_id as $id) {
            $permission = Permission::withTrashed()->find($id);

            if (! $permission) {
                continue; // skip if not found
            }

            DB::transaction(function () use ($permission, &$restoredPermissions) {
                $permission->restore();

                $relations = $permission->getAutoDeleteRelations();
                RestoreHelper::cascadeRestore($permission, $relations);

                $restoredPermissions->push(
                    $permission->fresh()->load(['roles'])
                );
            });
        }

        // return null if nothing restored
        if ($restoredPermissions->isEmpty()) {
            return null;
        }

        // if only one permission restored, return Permission model
        if ($restoredPermissions->count() === 1) {
            return $restoredPermissions->first();
        }

        // otherwise return as Eloquent Collection
        return new \Illuminate\Database\Eloquent\Collection($restoredPermissions->all());
        }
    }
