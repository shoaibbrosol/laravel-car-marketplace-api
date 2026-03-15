<?php

declare(strict_types=1);

namespace App\Filters\Admin\v1;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;
use Spatie\QueryBuilder\Filters\Filter;

class UserRoleFilter implements Filter
{
    /**
     * Apply the filter on users by role name
     */
    public function __invoke(Builder $query, $value, string $property): void
    {
        // Ensure $value is an array
        $rolesInput = is_array($value) ? $value : [$value];

        // Normalize all role names in the array
        $normalizedRoles = collect($rolesInput)->map(function ($role) {
            return normalizeName($role);
        });

        // Get all matching role names from DB
        $roles = Role::whereIn('name', $normalizedRoles)->pluck('name');

        if ($roles->isNotEmpty()) {
            // Filter users that have ANY of the matching roles
            $query->whereHas('roles', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            });
        } else {
            // Force empty result if no matching role
            $query->whereRaw('1 = 0');
        }
    }
}
