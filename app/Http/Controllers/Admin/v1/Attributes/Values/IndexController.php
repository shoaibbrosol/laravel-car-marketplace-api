<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes\Values;

use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\AttributeValues\AttributeValueCollection;
use Spatie\QueryBuilder\AllowedInclude;

final readonly class IndexController
{
    public function __invoke(Request $request)
    {
        $values = QueryBuilder::for(AttributeValue::query())
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $query->where('value', 'like', "%{$val}%");
                    }
                }),
                AllowedFilter::exact('attribute_id'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::trashed(),
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('attribute'),
            ])
            ->allowedSorts(['name','slug','value','sort_order','is_active','is_default','updated_at','created_at', 'id'])
            ->defaultSort('-id')
            ->select($request->filled('fields') ? explode(',', (string) $request->fields) : ['*'])
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit' , 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse(new AttributeValueCollection($values));
    }
}
