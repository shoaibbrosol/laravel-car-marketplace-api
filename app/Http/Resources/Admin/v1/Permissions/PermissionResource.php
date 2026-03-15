<?php
declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Permissions;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Http\Resources\Admin\v1\Roles\RoleResource;
use App\Models\User;

class PermissionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Parse 'fields' from query
        $requestedFields = collect(explode(',', $request->query('fields','')))
            ->filter()
            ->map(fn($field) => trim($field))
            ->filter()
            ->values();

        // Default fields
        $defaultFields = collect([
            'name' => $this->resource->name ?? null,
            'title' => $this->resource->title ?? null,
            'is_active' => $this->resource->is_active ?? null,
            'is_default' => $this->resource->is_default ?? null,
            'module_name' => $this->resource->module_name ?? null,
            'sub_module_name' => $this->resource->sub_module_name ?? null,
            'sort_order' => $this->resource->sort_order ?? 0,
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
            'type' => 'permissions',
            'attributes' => $attributes,
            'relationships' => [
                'users' => [
                    'data' => UserResource::collection($this->whenLoaded('users')),
                ],
                'roles' => [
                    'data' => RoleResource::collection($this->whenLoaded('roles')),
                ],
            ],
            'links' => [
                'self' => $this->resource->id
                    ? route('admin-v1:permissions:show', ['permission' => $this->resource->id])
                    : null,
            ],
        ];
    }
}