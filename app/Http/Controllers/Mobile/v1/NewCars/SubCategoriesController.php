<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\NewCars;

use App\Http\Resources\Mobile\v1\NewCars\SubCategoryCollection;
use App\Models\SubCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class SubCategoriesController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = QueryBuilder::for(SubCategory::class)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::exact('slug'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                // filter[category]=suv (by category slug)
                AllowedFilter::callback('category', function ($q, $value): void {
                    $slug = is_array($value) ? reset($value) : $value;
                    if (null !== $slug && '' !== $slug) {
                        $q->whereHas('category', function ($sub) use ($slug): void {
                            $sub->where('slug', $slug)->where('is_active', true);
                        });
                    }
                }),
            ])
            ->allowedSorts(['sort_order','name'])
            ->allowedIncludes(['category','media'])
            ->with(['media'])
            ->where('is_active', true)
            ->defaultSort('sort_order')
            ->select(['id','name','slug','icon','is_default'])
            ->getEloquentBuilder()
            ->paginate(
                (int) $request->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                (int) $request->get('page', 1),
            );

        return new JsonResponse(new SubCategoryCollection($data));
    }
}
