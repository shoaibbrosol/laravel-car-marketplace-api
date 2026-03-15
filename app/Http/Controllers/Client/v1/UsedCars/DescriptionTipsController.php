<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\DescriptionTip;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class DescriptionTipsController extends BaseController
{
    public function __invoke(Request $request)
    {
        $builder = QueryBuilder::for(DescriptionTip::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                'content',
                'content_name',
            ])
            ->allowedSorts([
                'id',
                'is_default',
                'content_name',
            ])
            ->defaultSort('-is_default', 'id')
            ->where('is_active', true)
            ->select(['id', 'content', 'content_name', 'is_default', 'is_active']);

        if ($request->filled('per_page')) {
            $paginator = $builder
                ->getEloquentBuilder()
                ->paginate(
                    (int) $request->get('per_page', config('app.pagination.limit', 20)),
                    ['*'],
                    'page',
                    (int) $request->get('page', 1)
                );

            return response()->json([
                'data' => $paginator->items(),
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'last_page' => $paginator->lastPage(),
                ],
            ]);
        }

        $tips = $builder->get();

        return response()->json([
            'data' => $tips,
        ]);
    }
}
