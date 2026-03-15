<?php

namespace App\Http\Controllers\Admin\v1\Inspection;

use App\Filters\Admin\v1\UserRoleFilter;
use App\Filters\Admin\v1\UserSearchFilter;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\v1\Users\UserCollection;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

class InspectorListController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            $builder = QueryBuilder::for(User::role('inspector'))
                ->allowedFilters([
                    AllowedFilter::partial('email'),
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
                    AllowedInclude::relationship('roles')
                ])
                ->select('id','email','name','phone_number')
                ->where('is_active',1)
                ->orderBy('updated_at', 'desc')
                ->getEloquentBuilder();

            if ($request->filled('per_page')) {
                $paginator = $builder
                    ->getEloquentBuilder()
                    ->paginate(
                        (int) $request->get('per_page', config('app.pagination.limit', 10)),
                        ['*'],
                        'page',
                        (int) $request->get('page', 1)
                    );
                return response()->json([
                    'data' => $paginator->getCollection()->values(),
                    'has_more_pages' => $paginator->hasMorePages(),
                    'pagination' => [
                        'current_page' => $paginator->currentPage(),
                        'per_page' => $paginator->perPage(),
                        'total' => $paginator->total(),
                        'last_page' => $paginator->lastPage(),
                    ],
                ]);
            }
            $collection = $builder->get();
            return response()->json([
                'data' => $collection->values(),
                'has_more_pages' => false,
            ]);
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
