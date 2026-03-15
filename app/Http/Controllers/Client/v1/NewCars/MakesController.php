<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Http\Resources\Client\v1\MakeCollection;
use App\Http\Resources\Client\v1\MakeResource;
use App\Models\Make;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class MakesController extends BaseController
{
    public function __invoke(Request $request)
    {
       $data = QueryBuilder::for(Make::class)

            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::exact('slug'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
            ])
            ->allowedSorts(['sort_order','name'])
            ->allowedIncludes(['media'])
            ->with(['media'])
            ->where('is_active', true)
            ->defaultSort(['-is_default','sort_order'])
            ->select(['id','name','slug','icon','sort_order','is_default'])
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit' , 10)),
                 ['*'],
                'page',
                 request()->get('page', 1)
            );
        return new JsonResponse(new MakeCollection($data));
    }
}
