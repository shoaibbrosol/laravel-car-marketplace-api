<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\NewCars;

use App\Http\Resources\Mobile\v1\NewCars\VehicleModelCollection;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ModelsController extends BaseController
{
    public function __invoke(Request $request)
    {
        $data = QueryBuilder::for(VehicleModel::class)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::exact('slug'),
                // allow filter[make]=toyota to filter by related make slug
                AllowedFilter::callback('make', function ($q, $value) {
                    $slug = is_array($value) ? reset($value) : $value;
                    if ($slug !== null && $slug !== '') {
                        $q->whereHas('make', function ($sub) use ($slug) {
                            $sub->where('slug', $slug)->where('is_active', true);
                        });
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
            ])
            ->allowedSorts(['sort_order','name'])
            ->allowedIncludes(['make'])
            ->where('is_active', true)
            ->defaultSort('sort_order')
            ->select(['id','name','slug','sort_order','is_default'])
            ->paginate(
                (int) request()->get('per_page', config('app.pagination.limit' , 10)),
                ['*'],
                'page',
                (int) request()->get('page', 1)
            );

        
        return new JsonResponse(new VehicleModelCollection($data));
    }
}
