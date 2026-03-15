<?php

namespace App\Http\Controllers\Mobile\v1\Users;

use App\Http\Resources\Admin\v1\Dealers\DealerCollection;
use App\Models\Dealer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Filters\Admin\v1\DealerSearchFilter;
use App\Filters\Admin\v1\DealerCityFilter;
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
            $users = QueryBuilder::for(Dealer::class)
                ->whereHas('dealer', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('email', 'like', '%' . $request->search . '%')
                        ->orWhere('phone_number', 'like', '%' . $request->search . '%');
                })
                ->allowedIncludes([
                    'dealer',
                    'dealer.city',
                ])
                ->allowedFilters([
                    AllowedFilter::custom('search', new DealerSearchFilter),
                    AllowedFilter::custom('city_id', new DealerCityFilter),
                    AllowedFilter::trashed(),
                ])
                ->allowedSorts([
                    'created_at',
                ])
                ->orderBy('updated_at', 'desc')
                ->getEloquentBuilder()
                ->where('sale_agent_id', auth()->user()->id)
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
                    data: new DealerCollection($users),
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
                'message' => 'Unable to load dealers. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
