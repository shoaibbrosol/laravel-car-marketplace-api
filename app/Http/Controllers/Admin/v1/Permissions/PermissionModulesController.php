<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;

class PermissionModulesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): JsonResponse
    {
        // Get all permissions with their module and submodule names
        $permissions = Permission::query()
            ->select('module_name', 'sub_module_name')
            ->whereNotNull('module_name')
            ->where('module_name', '!=', '')
            ->orderBy('module_name')
            ->orderBy('sub_module_name')
            ->get();

        // Group permissions by module
        $grouped = $permissions->groupBy('module_name');

        // Transform the data into the desired structure with module as key and direct array of submodules
        $result = [];
        foreach ($grouped as $moduleName => $items) {
            // Get unique, non-empty submodules for this module
            $result[$moduleName] = $items
                ->pluck('sub_module_name')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
        }

        return response()->json([
            'data' => $result
        ]);
    }
}
