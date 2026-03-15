<?php

namespace App\Http\Controllers\Admin\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionLead;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $statuses = [
            'incomplete',
            'open',
            'confirm',
            'refund',
            'reschedule',
            'assigned',
            'in_progress',
            'reviewed',
            'complete',
            'rejected',
        ];
        $value = $request->search;
        $builder = QueryBuilder::for(InspectionLead::class)
            ->allowedIncludes([
                AllowedInclude::relationship('user'),
                AllowedInclude::relationship('Inspector'),
            ])
            ->defaultSort(['-id']);
        $baseQuery = clone $builder->getEloquentBuilder();
        $baseQuery->reorder();
        $statusCounts = $baseQuery
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->orderByRaw('COUNT(*) DESC')
            ->pluck('count', 'status')
            ->toArray();

        /**
         * Ensure all statuses exist (even 0 count)
         */
        $finalStatusCounts = [];
        foreach ($statuses as $status) {
            $finalStatusCounts[$status] = $statusCounts[$status] ?? 0;
        }

        $totalCount = array_sum($finalStatusCounts);
        $builder = $builder->allowedFilters([
            AllowedFilter::exact('inspector_id'),
            AllowedFilter::exact('name'),
            AllowedFilter::exact('phone'),
            AllowedFilter::exact('email'),
            AllowedFilter::exact('make'),
            AllowedFilter::exact('model'),
            AllowedFilter::exact('variant'),
            AllowedFilter::exact('model_year'),
            AllowedFilter::exact('city'),
            AllowedFilter::exact('area'),
            AllowedFilter::exact('engine_capacity'),
            AllowedFilter::exact('fuel_type'),
            AllowedFilter::exact('mileage'),
            AllowedFilter::exact('no_of_doors'),
            AllowedFilter::exact('no_of_seats'),
            AllowedFilter::exact('transmission'),
            AllowedFilter::exact('status'),
        ])->when(!empty($value), function ($query) use ($value) {
            $query->where(function ($q) use ($value) {
                $q->where('make', 'like', "%{$value}%")
                    ->orWhere('model', 'like', "%{$value}%")
                    ->orWhere('variant', 'like', "%{$value}%");
            });
        });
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
                'counts' => [
                    'total' => $totalCount,
                    'by_status' => $finalStatusCounts,
                ],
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
            'counts' => [
                'total' => $totalCount,
                'by_status' => $finalStatusCounts,
            ],
            'has_more_pages' => false,
        ]);
    }
}
