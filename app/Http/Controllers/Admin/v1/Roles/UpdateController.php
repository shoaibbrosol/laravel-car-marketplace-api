<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Roles;

use App\Http\Requests\Admin\v1\Roles\UpdateRequest;
use App\Actions\Admin\v1\Roles\UpdateRoleAction;
use App\Models\Role;

final readonly class UpdateController
{
    public function __construct(
        private UpdateRoleAction $updateRole,
        ) {}
    public function __invoke(UpdateRequest $request, Role $role)
    {
        try {
            $role = $this->updateRole->handle(
                payload: $request->payload(),
            );

            return response()->json([
                'success' => true,
                'message' => 'Role updated successfully with assigned permissions.',
                'data' => $role,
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
                //'error' => config('app.debug') ? $e->getMessage() : null,
                'message' => 'This role name is already taken. Please choose another or Rename/Restore existing role.',
            ], 422);
        }
    }
}
