<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\NewCars;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class SearchController extends BaseController
{
    public function __invoke(Request $request)
    {
        $perPage = (int) ($request->query('per_page', 20));

        $base = QueryBuilder::for(Variant::class)
            ->with([
                'vehicleModel.make',
                'subCategory.category',
                // Eager load medias for thumbnail selection
                'medias' => function ($q): void {
                    $q->where('is_active', true)
                        ->orderByDesc('is_thumbnail')
                        ->orderBy('sort_order');
                },
                // Eager load attributes for quick lookup (transmission, engine type, displacement)
                'variantAttributeValues.attribute',
                'variantAttributeValues.attributeValue',
            ])
            ->where('is_active', true)
            ->allowedFilters([
                // make (slug) - supports multi-select comma separated e.g., toyota,honda
                AllowedFilter::callback('make', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $raw = is_array($value) ? $value : explode(',', (string) $value);
                    $slugs = array_values(array_filter(array_map('trim', $raw)));
                    if (empty($slugs)) {
                        return;
                    }
                    $query->whereHas('vehicleModel.make', function ($q) use ($slugs): void {
                        $q->whereIn('slug', $slugs)->where('is_active', true);
                    });
                }),
                // model (slug) - supports multi-select comma separated
                AllowedFilter::callback('model', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $raw = is_array($value) ? $value : explode(',', (string) $value);
                    $slugs = array_values(array_filter(array_map('trim', $raw)));
                    if (empty($slugs)) {
                        return;
                    }
                    $query->whereHas('vehicleModel', function ($q) use ($slugs): void {
                        $q->whereIn('slug', $slugs)->where('is_active', true);
                    });
                }),
                // keyword (partial search by variant/model/make names)
                AllowedFilter::callback('search', function (Builder $query, $value): void {
                    if (null === $value) {
                        return;
                    }
                    $raw = is_array($value) ? $value : [(string) $value];
                    $term = trim(implode(' ', array_filter(array_map('trim', $raw))));
                    if ('' === $term) {
                        return;
                    }
                    $like = '%' . str_replace('%', '\\%', $term) . '%';
                    $query->where(function ($q) use ($like): void {
                        $q->where('name', 'like', $like);
                    });
                }),
                // subcategory (slug) - supports multi-select comma separated
                AllowedFilter::callback('subcategory', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $raw = is_array($value) ? $value : explode(',', (string) $value);
                    $slugs = array_values(array_filter(array_map('trim', $raw)));
                    if (empty($slugs)) {
                        return;
                    }
                    $query->whereHas('subCategory', function ($q) use ($slugs): void {
                        $q->whereIn('slug', $slugs)->where('is_active', true);
                    });
                }),
                // category (slug) - supports multi-select comma separated
                AllowedFilter::callback('category', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $raw = is_array($value) ? $value : explode(',', (string) $value);
                    $slugs = array_values(array_filter(array_map('trim', $raw)));
                    if (empty($slugs)) {
                        return;
                    }
                    $query->whereHas('subCategory.category', function ($q) use ($slugs): void {
                        $q->whereIn('slug', $slugs)->where('is_active', true);
                    });
                }),
                // price_from / price_to (support array values)
                AllowedFilter::callback('price_from', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null === $raw || '' === $raw) {
                        return;
                    }
                    $query->where('price', '>=', (float) $raw);
                }),
                AllowedFilter::callback('price_to', function (Builder $query, $value): void {
                    if (null === $value || '' === $value) {
                        return;
                    }
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    if (null === $raw || '' === $raw) {
                        return;
                    }
                    $query->where('price', '<=', (float) $raw);
                }),
                // special_type (placeholder)
                AllowedFilter::callback('special_type', function (Builder $query, $value): void {
                    // Future mapping: e.g. EV, luxury flags via attributes/categories
                }),
            ])
            ->allowedSorts(['sort_order', 'name', 'price'])
            ->defaultSort('sort_order', 'name');

        $paginator = $base->paginate($perPage)->appends($request->query());

        $data = $paginator->getCollection()->map(function (Variant $v) {
            $makeName = optional(optional($v->vehicleModel)->make)->name;
            $modelName = optional($v->vehicleModel)->name;
            $variantName = $v->name;
            $titleParts = array_filter([$makeName, $modelName, $variantName]);
            $title = implode(' ', $titleParts);

            // Pick thumbnail from medias: prefer is_thumbnail, else first active image
            $thumbMedia = $v->medias->first();
            $thumbPath = $thumbMedia->path ?? '/uploads/dummy-thumbnail.jpg';

            // Map key attributes by slug
            $transmission = null;
            $engineType = null;
            $engineCc = null;
            $mileage = null;
            $attrValues = $v->variantAttributeValues ?? collect();
            foreach ($attrValues as $vav) {
                $attr = $vav->attribute;
                $valName = null !== $vav->attributeValue ? $vav->attributeValue->name : ('1' === $vav->custom_value || '0' === $vav->custom_value ? (1 === $vav->custom_value ? 'Yes' : 'No') : $vav->custom_value);
                if ('Transmission' === $attr->name) {
                    $transmission = $valName;
                } elseif ('Fuel Type' === $attr->name) {
                    $engineType = $valName;
                } elseif ('Displacement' === $attr->name) {
                    $engineCc = $valName;
                } elseif (isset($attr->name) && (false !== mb_stripos($attr->name, 'mileage') || false !== mb_stripos($attr->name, 'km/l'))) {
                    $mileage = $valName;
                }
            }

            return [
                'id' => $v->id,
                'make_slug' => optional(optional($v->vehicleModel)->make)->slug,
                'model_slug' => optional($v->vehicleModel)->slug,
                'variant_slug' => $v->slug,
                'title' => $title,
                'make' => $makeName,
                'model' => $modelName,
                'subcategory' => optional($v->subCategory)->name,
                'category' => optional(optional($v->subCategory)->category)->name,
                'transmission' => $transmission,
                'engine_type' => $engineType,
                'engine_cc' => $engineCc,
                'mileage' => $mileage,
                'price' => $v->price ? (float) $v->price : null,
                'price_formatted' => $v->price ? $this->formatPricePKR((float) $v->price) : null,
                'thumbnail' => $thumbPath,
            ];
        })->values();

        return response()->json([
            'data' => $data,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    private function formatPricePKR(float $value): string
    {
        // basic human-readable formatting, e.g., PKR 4.3 Million
        if ($value >= 10000000) {
            return 'PKR ' . round($value / 1000000, 1) . ' Million';
        }
        if ($value >= 1000000) {
            return 'PKR ' . round($value / 1000000, 1) . ' Million';
        }
        if ($value >= 100000) {
            return 'PKR ' . number_format((int) $value);
        }
        return 'PKR ' . number_format((int) $value);
    }
}
