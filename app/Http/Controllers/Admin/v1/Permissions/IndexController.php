<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Permissions;

use Illuminate\Http\Request;
use App\Models\Permission;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Permissions\PermissionCollection;
use Illuminate\Auth\Access\AuthorizationException;
use App\Filters\Admin\v1\PermissionSearchFilter;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $permisssions = QueryBuilder::for(Permission::class)
                ->allowedFilters([
                    AllowedFilter::exact('is_active'),
                    AllowedFilter::exact('is_default'),
                    AllowedFilter::partial('name'),
                    AllowedFilter::partial('module_name'),
                    AllowedFilter::trashed(),
                    AllowedFilter::custom('search', new PermissionSearchFilter),
                ])
                ->allowedSorts([
                    'title',
                    'slug',
                    'module_name',
                    'created_at',
                    'updated_at',
                    'sort_order'
                ])
                ->allowedIncludes(['roles', 'users'])
                ->select(request()->fields ? explode(',', request()->fields) : ['*'])
                ->orderBy('updated_at', 'desc')
                ->getEloquentBuilder()
                ->paginate(
                    perPage: (int) request()->get('per_page', config('app.pagination.limit', 10)),
                    columns: ['*'],
                    pageName: 'page',
                    page: (int) request()->get('page', 1)
                );

            if ($permisssions->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No permisssions found matching your filters.',
                    'data' => [],
                ], 200);
            }
            
             return new JsonResponse(
                data: new PermissionCollection(
                    resource: $permisssions
                )
            );

        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this data.',
                'data' => [],
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load permisssions. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
