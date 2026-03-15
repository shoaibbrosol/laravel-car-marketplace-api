<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Roles;

use Illuminate\Http\Request;
use App\Models\Role;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Roles\RoleCollection;
use Illuminate\Auth\Access\AuthorizationException;
use App\Filters\Admin\v1\RoleSearchFilter;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $roles = QueryBuilder::for(Role::class)
                ->allowedFilters([
                    AllowedFilter::exact('is_active'),
                    AllowedFilter::exact('is_default'),
                    AllowedFilter::trashed(),
                    AllowedFilter::custom('search', new RoleSearchFilter),
                ])
                ->allowedSorts([
                    'name',
                    'sort_order',
                    'created_at',
                    'updated_at',
                ])
                ->allowedIncludes(['permissions', 'users'])
                ->select(request()->fields ? explode(',', request()->fields) : ['*'])
                ->orderBy('updated_at', 'desc')
                ->getEloquentBuilder()
                ->paginate(
                    perPage: (int) request()->get('per_page', config('app.pagination.limit', 10)),
                    columns: ['*'],
                    pageName: 'page',
                    page: (int) request()->get('page', 1)
                );

            if ($roles->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No roles found matching your filters.',
                    'data' => [],
                    'last_page' => 0,
                    'total' => 0,
                ], 200);
            }
            
             return new JsonResponse(
                data: new RoleCollection(
                    resource: $roles
                )
            );

        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this data.',
                'data' => [],
                'last_page' => 0,
                'total' => 0,
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load roles. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
