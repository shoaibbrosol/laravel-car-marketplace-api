<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Http\Requests\Admin\v1\Permissions\UpdateRequest;
use App\Actions\Admin\v1\Permissions\UpdatePermissionAction;
use App\Models\Permission;

final readonly class UpdateController
{
    public function __construct(
        private UpdatePermissionAction $updatePermission,
        ) {}
    public function __invoke(UpdateRequest $request, Permission $permission)
    {
        try {
            $permission = $this->updatePermission->handle(
                payload: $request->payload(),
            );

            activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->useLog('permission_updated')
                ->withProperties(['method' => 'permission_updated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has updated a permission.');


            return response()->json([
                'success' => true,
                'message' => 'Permission updated successfully with assigned permissions.',
                'data' => $permission,
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'This permission name is already taken. Please choose another or Rename/Restore existing permission.',
            ], 422);
        }
    }
}
