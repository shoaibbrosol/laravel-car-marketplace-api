<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Enums\Admin\v1\SubCategoryStatus;
use App\Http\Resources\Client\v1\SubCategoryCollection;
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
                AllowedFilter::callback('category', function ($q, $value) {
                    $slug = is_array($value) ? reset($value) : $value;
                    if ($slug !== null && $slug !== '') {
                        $q->whereHas('category', function ($sub) use ($slug) {
                            $sub->where('slug', $slug)->where('is_active', true);
                        });
                    }
                }),
            ])
            ->allowedSorts(['sort_order','name'])
            ->allowedIncludes(['category','media'])
            // Always eager-load media so client receives icon derived from media path
            ->with(['media'])
            ->where('is_active', true)
            ->where('status', SubCategoryStatus::ACTIVE)
            ->defaultSort('sort_order')
            ->select(['id','name','slug','icon','is_default'])
            ->getEloquentBuilder()
            ->paginate(
                (int) $request->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                (int) $request->get('page', 1)
            );

        return new JsonResponse(new SubCategoryCollection($data));
    }
}
