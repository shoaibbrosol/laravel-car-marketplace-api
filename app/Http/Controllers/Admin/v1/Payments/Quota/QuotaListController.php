<?php

namespace App\Http\Controllers\Admin\v1\Payments\Quota;

use App\Http\Resources\Admin\v1\Payments\Quota\QuotaListResource;
use App\Models\Quota;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class QuotaListController
{
    public function __invoke(Request $request)
    {
        try {
            $orders = QueryBuilder::for(Quota::class)
                ->allowedFilters([
                    AllowedFilter::callback('name', function ($query, $value) {
                        $query->whereHas('user', function ($q) use ($value) {
                            $q->where('name', $value);
                        });
                    }),
                    AllowedFilter::callback('created_at', function ($query, $value) {
                        $start_date = Carbon::parse($value)->startOfDay();
                        $end_date = Carbon::parse($value)->endOfDay();
                        $query->whereBetween('created_at', [$start_date, $end_date]);
                    }),
                    AllowedFilter::callback('validity', function ($query, $value) {
                        $query->where('validity', $value);
                    }),
                    AllowedFilter::trashed(),
                ])
                ->allowedSorts([
                    'validity',
                    'credit',
                    'allocated_credit',
                    'created_at',
                    AllowedSort::callback('name', function ($query, $direction) {
                        $query->join('users', 'users.id', '=', 'users_quotas.user_id')
                            ->orderBy('users.name', $direction ? 'desc' : 'asc')
                            ->select('users_quotas.*'); // Important to avoid ambiguous columns
                    }),
                ])->with('user')
                ->select(['*'])
                ->orderBy('users_quotas.created_at', 'desc')
                ->getEloquentBuilder()
                ->paginate(
                    request()->get('per_page', config('app.pagination.limit', 10)),
                    ['*'],
                    'page',
                    request()->get('page', 1)
                );

            return new JsonResponse(new QuotaListResource($orders));
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
