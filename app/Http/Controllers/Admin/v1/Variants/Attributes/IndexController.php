<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants\Attributes;

use App\Http\Resources\Admin\v1\VariantAttributeValues\VariantAttributeValueCollection;
use App\Models\Variant;
use App\Models\VariantAttributeValue;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class IndexController
{
    public function __invoke(Request $request,$variant): JsonResponse
    {
        $variant = Variant::find($variant);
        if (!$variant) {
            return response()->json([
                'message' => 'Variant not found',
            ], 404);
        }
        $builder = QueryBuilder::for(VariantAttributeValue::class)
            ->where('variant_id', $variant->id)
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::exact('attribute_id'),
                AllowedFilter::exact('attribute_value_id'),
                // alias 'search' to search attribute name/slug
                AllowedFilter::callback('search', function ($query, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $query->whereHas('attribute', function ($w) use ($val) {
                            $w->where(function ($q) use ($val) {
                                $q->where('name', 'like', "%{$val}%")
                                  ->orWhere('slug', 'like', "%{$val}%");
                            });
                        });
                    }
                }),
                // Filter by related attribute fields
                AllowedFilter::callback('input_type', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($raw !== null && $raw !== '') {
                        $query->whereHas('attribute', function ($q) use ($raw) {
                            $q->where('input_type', (string) $raw);
                        });
                    }
                }),
                AllowedFilter::callback('type', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($raw !== null && $raw !== '') {
                        $query->whereHas('attribute', function ($q) use ($raw) {
                            $q->where('type', (string) $raw);
                        });
                    }
                }),
                AllowedFilter::callback('engine_type_excluded', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($raw !== null && $raw !== '') {
                        $query->whereHas('attribute', function ($q) use ($raw) {
                            $q->where('engine_type_excluded', (string) $raw);
                        });
                    }
                }),
                AllowedFilter::callback('section_type', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($raw !== null && $raw !== '') {
                        $query->whereHas('attribute', function ($q) use ($raw) {
                            $q->where('section_type', (string) $raw);
                        });
                    }
                }),
                AllowedFilter::callback('is_active', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $bool = filter_var($raw, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
                    if ($bool !== null) {
                        $query->whereHas('attribute', function ($q) use ($bool) {
                            $q->where('is_active', $bool);
                        });
                    }
                }),
                AllowedFilter::callback('is_default', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $bool = filter_var($raw, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
                    if ($bool !== null) {
                        $query->whereHas('attribute', function ($q) use ($bool) {
                            $q->where('is_default', $bool);
                        });
                    }
                }),
                AllowedFilter::callback('is_required', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $bool = filter_var($raw, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
                    if ($bool !== null) {
                        $query->whereHas('attribute', function ($q) use ($bool) {
                            $q->where('is_required', $bool);
                        });
                    }
                }),
                // sub_category pivot existence on related attribute
                AllowedFilter::callback('sub_category_id', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $id = (int) $raw;
                    if ($id > 0) {
                        $query->whereHas('attribute', function ($qa) use ($id) {
                            $qa->whereExists(function ($q) use ($id) {
                                $q->from('sub_category_attributes as sca')
                                    ->whereColumn('sca.attribute_id', 'attributes.id')
                                    ->where('sca.sub_category_id', $id);
                            });
                        });
                    }
                }),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts(['id','created_at','updated_at'])
            ->allowedIncludes([
                AllowedInclude::relationship('attribute'),
                AllowedInclude::relationship('attribute.attributeValues'),
                AllowedInclude::relationship('attributeValue'),
            ])
            ->defaultSort('-id')
            ->select($request->filled('fields') ? explode(',', (string) $request->fields) : ['*'])
            ->orderBy('updated_at', 'desc')
            ->getEloquentBuilder();

        $paginator = $builder->paginate(
            (int) $request->get('per_page', config('app.pagination.limit', 10)),
            ['*'],
            'page',
            (int) $request->get('page', 1)
        );

        return new JsonResponse(new VariantAttributeValueCollection($paginator));
    }
}
