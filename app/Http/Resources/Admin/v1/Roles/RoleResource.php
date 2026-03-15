<?php

namespace App\Http\Resources\Admin\v1\Roles;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\User;

class RoleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Parse 'fields' from query
        $requestedFields = collect(explode(',', $request->query('fields')))
            ->filter()
            ->map(fn($field) => trim($field))
            ->filter()
            ->values();

        // Default fields
        $defaultFields = collect([
            'name' => $this->resource->name ?? null,
            'title' => $this->resource->title ?? null,
            'status' => $this->resource->status ?? null,
            'is_active' => $this->resource->is_active ?? null,
            'is_default' => $this->resource->is_default ?? null,
            'super_admin' => $this->resource->super_admin ? true : false,
            'sort' => $this->resource->sort_order ?? '',
            'guard_name' => $this->resource->guard_name ?? null,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
            'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
        ]);

        $attributes = $requestedFields->isNotEmpty()
            ? $defaultFields->only($requestedFields)
            : $defaultFields;

        return [
            'id' => (string) $this->resource->id,
            'type' => 'roles',
            'attributes' => $attributes,
            'relationships' => [
                'permissions' => $this->whenLoaded('permissions', function () {
                        return $this->permissions->map(function ($permission) {
                            return [
                                'id' => (string) $permission->id,
                                'name' => $permission->name,
                                'guard_name' => $permission->guard_name,
                            ];
                        });
                    }),
                'users' => $this->whenLoaded('users', function () {
                    return $this->users->map(function (User $user) {
                        return [
                            'id' => (string) $user->id,
                            'name' => $user->name,
                            'email' => $user->email,
                        ];
                    });
                }),
            ],
            'links' => [
                'self' => $this->resource->id
                    ? route('admin-v1:roles:show', ['role' => $this->resource->id])
                    : null,
            ],
        ];
    }
}