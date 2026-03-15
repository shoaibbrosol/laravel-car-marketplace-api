<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Colors;

use App\Models\Color;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $builder = QueryBuilder::for(Color::class)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::partial('display_name'),
                AllowedFilter::partial('slug'),
                AllowedFilter::exact('is_active'),
            ])
            ->allowedSorts(['sort_order', 'name'])
            ->where('is_active', true)
            ->defaultSort(['-is_default', 'sort_order','id'])
            ->select(['id','name','value','display_name','slug','icon','is_default']);

        if ($request->filled('per_page')) {
            $paginator = $builder
                ->getEloquentBuilder()
                ->paginate(
                    (int) $request->get('per_page', config('app.pagination.limit', 10)),
                    ['*'],
                    'page',
                    (int) $request->get('page', 1),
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

    }
}
