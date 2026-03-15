<?php

namespace App\Http\Controllers\Client\v1\Users;

use App\Http\Resources\Admin\v1\Dealers\DealerCollection;
use App\Models\Dealer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedInclude;
use App\Filters\Admin\v1\DealerSearchFilter;
use App\Filters\Admin\v1\DealerCityFilter;
use App\Filters\Admin\v1\UserSearchFilter;
use App\Http\Resources\Admin\v1\Users\UserCollection;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Models\User;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class GetDealersController
{
    public function __invoke(Request $request)
    {
        //  Disable Telescope recording for this search request to improve performance
        if (class_exists('\Laravel\Telescope\Telescope')) {
            return \Laravel\Telescope\Telescope::withoutRecording(function () use ($request) {
                return $this->GetDealers($request);
            });
        }
        return $this->GetDealers($request);
    }

    public function GetDealers(Request $request): JsonResponse
    {
        try {
            $users = QueryBuilder::for(User::class)
                ->allowedIncludes([
                    'city',
                ])
                ->allowedFilters([
                    AllowedFilter::custom('search', new UserSearchFilter),
                    AllowedFilter::custom('city_id', new DealerCityFilter),
                    AllowedFilter::trashed(),
                ])
                ->allowedSorts([
                    'created_at',
                ])
                ->where('is_active', 1)->where('status', 'verified')
                ->with('medias')
                ->where('user_type', 'dealer')
                ->orderBy('updated_at', 'desc')
                ->paginate(
                    perPage: request()->get('per_page', config('app.pagination.limit', 10)),
                    pageName: 'page',
                    page: request()->get('page', 1)
                );

            if ($users->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No dealers match your search or filters.',
                    'data' => [],
                    'last_page' => 0,
                    'total' => 0,
                ], 200);
            }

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
            dd($e); 
            return response()->json([
                'success' => false,
                'message' => 'Unable to load dealers. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
