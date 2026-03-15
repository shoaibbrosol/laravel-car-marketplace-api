<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\v1\Permissions\DeleteRequest;
use App\Actions\Admin\v1\Permissions\DeletePermissionAction;

final class DeleteController extends Controller
{
    public function __construct(
        private DeletePermissionAction $deletePermission,
        ) {}
    public function __invoke(DeleteRequest $request)
    {
        try {
            $payload = $request->payload();
            $deletedPermissions = $this->deletePermission->handle($payload);

            return response()->json([
                'success' => true,
                'message' => 'Permission(s) soft deleted successfully.',
                'data'    => $deletedPermissions,
            ]);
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
                'message' => $e->getMessage(),
            ], 422);
        } 
    }
}