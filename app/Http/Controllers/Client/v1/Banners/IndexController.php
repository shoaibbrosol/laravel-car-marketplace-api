<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Banners;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class IndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $banners = QueryBuilder::for(Banner::class)
            ->allowedFilters([
                AllowedFilter::exact('position'),
                AllowedFilter::exact('layout'),
                AllowedFilter::exact('grid'),
                AllowedFilter::exact('view_at'),
            ])
            ->allowedSorts(['id', 'position'])
            ->defaultSort('-id')
            ->with(['medias' => function ($q): void {
                $q->orderBy('sort');
            }])
            ->get();

        return response()->json($banners);
    }
}
