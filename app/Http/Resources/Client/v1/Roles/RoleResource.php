<?php

namespace App\Http\Resources\Client\v1\Roles;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Only include roles for the authenticated user
        $roles = $this->whenLoaded('roles', fn() =>
            $this->roles->map(function ($role) {
                return [
                    'id' => (string) $role->id,
                    'name' => $role->name,
                    'title' => $role->title ?? null,
                    'status' => $role->status ?? null,
                    'is_active' => (bool) $role->is_active,
                    'is_default' => (bool) $role->is_default,
                    'super_admin' => (bool) $role->super_admin,
                    'sort_order' => $role->sort_order ?? 0,
                    'guard_name' => $role->guard_name,
                    'created_at' => $role->created_at?->toDateTimeString(),
                    'updated_at' => $role->updated_at?->toDateTimeString(),
                    'deleted_at' => $role->deleted_at?->toDateTimeString(),
                    'permissions' => $role->whenLoaded('permissions', fn() =>
                        $role->permissions->map(fn($permission) => [
                            'id' => (string) $permission->id,
                            'name' => $permission->name,
                            'guard_name' => $permission->guard_name,
                        ])
                    ),
                ];
            })
        );

        return [
            'id' => (string) $this->id,
            'type' => 'user_roles',
            'roles' => $roles,
            'links' => [
                'self' => route('client-v1:users:show'),
            ],
        ];
    }
}
