<?php

namespace App\Http\Controllers\Admin\v1\Permissions;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\v1\Permissions\GroupedPermissionCollection;
use App\Http\Resources\Admin\v1\Permissions\PermissionCollection;
use App\Models\Permission;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

class PermissionByGroupedController extends Controller
{
    public function __invoke()
    {
        try {
            $permisssions = QueryBuilder::for(Permission::class)
                ->select(['*'])
                ->orderBy('updated_at', 'desc')
                ->get()
                ->groupBy(['module_name', 'sub_module_name']);

            if ($permisssions->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No permisssions found matching your filters.',
                    'data' => [],
                ], 200);
            }
            
             return new JsonResponse(
                data: new GroupedPermissionCollection($permisssions)
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load permisssions. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
