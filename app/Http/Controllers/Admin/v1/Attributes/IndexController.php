<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Models\Attribute;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Attributes\AttributeCollection;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class IndexController
{
    public function __invoke(Request $request)
    {

        $attributes = QueryBuilder::for(Attribute::class)
            ->allowedFilters([
                // search by name or slug
                AllowedFilter::callback('search', function ($query, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $query->where(function ($w) use ($val) {
                            $w->where('name', 'like', "%{$val}%")
                              ->orWhere('slug', 'like', "%{$val}%");
                        });
                    }
                }),
                // enums / exact matches
                AllowedFilter::exact('id'),
                AllowedFilter::exact('type'),
                AllowedFilter::exact('engine_type_excluded'),
                AllowedFilter::exact('section_type'),
                AllowedFilter::exact('input_type'),
                AllowedFilter::trashed(),
                // booleans with safe casting
                AllowedFilter::callback('is_active', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $bool = filter_var($raw, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
                    if ($bool !== null) {
                        $query->where('is_active', $bool);
                    }
                }),
                AllowedFilter::callback('is_default', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $bool = filter_var($raw, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
                    if ($bool !== null) {
                        $query->where('is_default', $bool);
                    }
                }),
                // sub_category pivot existence
                AllowedFilter::callback('sub_category_id', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $id = (int) $raw;
                    if ($id > 0) {
                        $query->whereExists(function ($q) use ($id) {
                            $q->from('sub_category_attributes as sca')
                                ->whereColumn('sca.attribute_id', 'attributes.id')
                                ->where('sca.sub_category_id', $id);
                        });
                    }
                }),
            ])
            ->allowedSorts(['name','created_at','updated_at','sort_order', 'id'])
            ->allowedIncludes([
                AllowedInclude::relationship('subCategories'),
                AllowedInclude::relationship('attributeValues'),
            ])
            ->defaultSort('-id')
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('updated_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit' , 10)),
                 ['*'],
                'page',
                 request()->get('page', 1)
            );

        return new JsonResponse(new AttributeCollection($attributes));
    }
}
