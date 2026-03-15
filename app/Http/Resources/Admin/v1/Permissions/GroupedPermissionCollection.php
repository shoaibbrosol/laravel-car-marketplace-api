<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Permissions;

use Illuminate\Http\Resources\Json\ResourceCollection;

class GroupedPermissionCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        $formatted = [];

        foreach ($this->collection as $module => $subModules) {
            foreach ($subModules as $subModule => $perms) {
                $actions = $perms->map(function ($perm) use ($subModule) {
                    $name = $perm->name;

                    if ($subModule) {
                        // remove "submodule." prefix
                        $name = str_replace($subModule . '.', '', $name);
                    } else {
                        // remove "module." prefix
                        $name = preg_replace('/^[^.]+\./', '', $name);
                    }

                    return [
                        'id' => $perm->id,
                        'name' => ucwords(str_replace('_', ' ', $name)),
                    ];
                })->values()->toArray();

                if (empty($subModule)) {
                    // Assign directly when no sub_module_name
                    $formatted[strtolower($module)] = $actions;
                } else {
                    $formatted[strtolower($module)][$subModule] = $actions;
                }
            }
        }

        return [
            'success' => true,
            'message' => 'Permission list retrieved successfully.',
            'data' => $formatted
        ];
    }
}
