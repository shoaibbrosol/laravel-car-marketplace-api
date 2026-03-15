<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Roles;

use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Helpers\RestoreHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\Roles\RestoreRequest;
use App\Http\Resources\Admin\v1\Roles\RoleResource;

final readonly class RestoreRoleController
{
    public function __invoke(RestoreRequest $request): JsonResponse
    {
        $restoredRoles = [];

        foreach ($request->role_id as $id) {
            $role = Role::withTrashed()
                ->findOrFail($id);

            DB::transaction(function () use (&$restoredRoles, $role) {
                $role->restore();

                activity()
                    ->performedOn($role)
                    ->causedBy(auth()->user())
                    ->useLog('role_restored')
                    ->withProperties(['method' => 'role_restored', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has restored the role ' . $role->name);

                $relations = $role->getAutoDeleteRelations();
                RestoreHelper::cascadeRestore($role, $relations);

                $restoredRoles[] = $role->fresh()->load(['permissions']); // get updated model
            });
        }
        
        return response()->json([
            'message' => 'Role(s) and related models restored successfully.',
            'data' => RoleResource::collection(collect($restoredRoles)),
        ]);
    }
}
