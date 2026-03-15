<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Users\UserCollection;
use App\Filters\Admin\v1\UserSearchFilter;
use App\Filters\Admin\v1\UserRoleFilter;
use Illuminate\Auth\Access\AuthorizationException;
use Spatie\QueryBuilder\AllowedInclude;

final class IndexController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $query = QueryBuilder::for(User::class)
                ->allowedFilters([
                    AllowedFilter::exact('is_active'),
                    AllowedFilter::exact('is_default'),
                    AllowedFilter::exact('area_id'),
                    AllowedFilter::exact('city_id'),
                    AllowedFilter::exact('user_type'),
                    AllowedFilter::partial('email'),
                    AllowedFilter::custom('role', new UserRoleFilter),
                    AllowedFilter::custom('search', new UserSearchFilter),
                    AllowedFilter::trashed(),
                ])
                ->allowedSorts([
                    'name',
                    'email',
                    'created_at',
                    'updated_at',
                    'is_default'
                ])
                ->allowedIncludes([
                    AllowedInclude::relationship('roles'),
                    AllowedInclude::relationship('permissions'),
                    AllowedInclude::relationship('medias'),
                ])
                ->with('dealers')
                ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
                ->orderBy('updated_at', 'desc')
                ->getEloquentBuilder();

            if (request()->has('page')) {
                $users = $query->paginate(
                    perPage: request()->get('per_page', config('app.pagination.limit', 10)),
                    pageName: 'page',
                    page: request()->get('page', 1)
                );
            } else {
                $users = $query->get();
            }


            if ($users->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No users match your search or filters.',
                    'data' => [],
                    'last_page' => 0,
                    'total' => 0,
                ], 200);
            }

           /*  return response()->json([
                'success' => true,
                'message' => 'List fetched',
                'data' => $users
            ]); */

            return new JsonResponse(
                data: new UserCollection($users),
            );
        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this data.',
                'data'  => [],
                'last_page' => 0,
                'total' => 0,
            ], 403); // AF-3
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load users. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
