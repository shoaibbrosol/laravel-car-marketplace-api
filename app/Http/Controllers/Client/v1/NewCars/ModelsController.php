<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Http\Resources\Client\v1\VehicleModelCollection;
use App\Models\VehicleModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ModelsController extends BaseController
{
    public function __invoke(Request $request)
    {
        // Ensure make relation can be eager loaded by selecting foreign key when requested via include
        $includeParam = (string) $request->query('include', '');
        $includeMake = false !== stripos($includeParam, 'make');
        $columns = ['id','name','slug','sort_order','is_default'];
        if ($includeMake) {
            $columns[] = 'make_id';
        }

        $data = QueryBuilder::for(VehicleModel::class)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::exact('slug'),
                // allow filter[make]=toyota to filter by related make slug
                AllowedFilter::callback('make', function ($q, $value): void {
                    $slug = is_array($value) ? reset($value) : $value;
                    if (null !== $slug && '' !== $slug) {
                        $q->whereHas('make', function ($sub) use ($slug): void {
                            $sub->where('slug', $slug)->where('is_active', true);
                        });
                    }
                }),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
            ])
            ->defaultSort(['-is_default','sort_order'])
            ->allowedIncludes(['make','subCategories'])
            ->where('is_active', true)
            ->select($columns)
            ->paginate(
                (int) request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                (int) request()->get('page', 1),
            );


        return new JsonResponse(new VehicleModelCollection($data));
    }
}
