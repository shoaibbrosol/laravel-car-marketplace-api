<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Http\Requests\Admin\v1\Permissions\StoreRequest;
use App\Actions\Admin\v1\Permissions\CreatePermissionAction;

final readonly class StoreController
{
    public function __construct(
        private CreatePermissionAction $createPermission,
        ) {}
    public function __invoke(StoreRequest $request)
    {
        try {
            $permission = $this->createPermission->handle(
                payload: $request->payload(),
            );

            activity()
                ->performedOn($permission)
                ->causedBy(auth()->user())
                ->useLog('permission_created')
                ->withProperties(['method' => 'permission_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' has created a new permission.');

            return response()->json([
                'success' => true,
                'message' => 'Permission created successfully with assigned role(s).',
                'data' => $permission,
            ], 201);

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

        } 
        catch (\Spatie\Permission\Exceptions\PermissionAlreadyExists $e) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'name' => 'This permission already exists.',
            ]);
        }
    }
}
