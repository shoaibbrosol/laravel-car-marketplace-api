<?php

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class PermissionSubModulesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): JsonResponse
    {
        $modules = Permission::query()
            ->whereNotNull('sub_module_name')
            ->where('sub_module_name', '!=', '')
            ->distinct()
            ->orderBy('sub_module_name')
            ->pluck('sub_module_name')
            ->values();

        return response()->json([
            'data' => $modules,
        ]);
    }
}
