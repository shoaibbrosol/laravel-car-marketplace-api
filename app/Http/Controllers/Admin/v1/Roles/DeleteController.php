<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Roles;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\Roles\DeleteRequest;
use App\Http\Resources\Admin\v1\Roles\RoleResource;

final class DeleteController extends Controller
{
    public function __invoke(DeleteRequest $request)  : JsonResponse
    {
        try {
            $roleIds = (array) $request->role_id;

            $deletedRoles = DB::transaction(function () use ($roleIds) {
                $roles = Role::whereIn('id', $roleIds)->get();

                foreach ($roles as $role) {
                    $role->delete(); // Observer handles related models

                    activity()
                        ->performedOn($role)
                        ->causedBy(auth()->user())
                        ->useLog('role_deleted')
                        ->withProperties(['method' => 'role_deleted', 'status' => 'success'])
                        ->log(auth()->user()->name . ' has deleted the role ' . $role->name);

                }

                return $roles;
            });

            // Now fetch soft-deleted roles to include deleted_at
            $deletedRoles = Role::withTrashed()
                ->with(['permissions'])
                ->whereIn('id', $roleIds)
                ->get();

            return response()->json([
                'message' => 'Role(s) and related models soft deleted successfully.',
                'data' => roleResource::collection($deletedRoles),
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
                'message' => 'Role(s) does not exist.',
            ], 422);
        } 
    }
}