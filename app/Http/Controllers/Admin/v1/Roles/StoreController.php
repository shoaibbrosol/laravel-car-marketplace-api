<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Roles;

use App\Http\Requests\Admin\v1\Roles\StoreRequest;
use App\Actions\Admin\v1\Roles\CreateRoleAction;
use App\Http\Payloads\Admin\v1\Roles\CreateRolePayload;
use App\Enums\Admin\v1\RoleStatus;

final readonly class StoreController
{
    public function __construct(
        private CreateRoleAction $createRole,
        ) {}
    public function __invoke(StoreRequest $request)
    {
        try {
            
            $role = $this->createRole->handle(
                payload: $request->payload(),
            );

            return response()->json([
                'success' => true,
                'message' => 'Role created successfully with assigned permissions.',
                'data' => $role,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first(),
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
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
