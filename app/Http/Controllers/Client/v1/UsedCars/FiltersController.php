<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Enums\Admin\v1\SubCategoryStatus;
use App\Models\Area;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\City;
use App\Models\Color;
use App\Models\Make;
use App\Models\Post;
use App\Models\Province;
use App\Models\SubCategory;
use App\Models\VariantAttributeValue;
use App\Models\VehicleModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Arr;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class FiltersController extends BaseController
{
    public function __invoke(Request $request)
    {
        /** -------------------------
         *  Price / Mileage / Engine
         *  -------------------------
         */
        $priceRange = Post::query()
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        $mileageRange = Post::query()
            ->selectRaw('MIN(mileage) as min_mileage, MAX(mileage) as max_mileage')
            ->first();

        // Engine capacity from Variant Attribute Values (attribute slug/name: displacement or engine-capacity)
        $engineAttrIds = Attribute::query()
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->whereIn('slug', ['engine-capacity', 'displacement'])
                    ->orWhereIn('name', ['Displacement', 'Engine Capacity']);
            })
            ->pluck('id');

        $engineCapacityRange = (object) ['min_capacity' => null, 'max_capacity' => null];
        if ($engineAttrIds->isNotEmpty()) {
            // From predefined attribute values
            $vals = AttributeValue::query()
                ->whereIn('attribute_id', $engineAttrIds)
                ->whereNotNull('value')
                ->selectRaw('MIN(CAST(value AS UNSIGNED)) as min_v, MAX(CAST(value AS UNSIGNED)) as max_v')
                ->first();

            // From custom values set on variants
            $customs = VariantAttributeValue::query()
                ->whereIn('attribute_id', $engineAttrIds)
                ->whereNotNull('custom_value')
                ->selectRaw('MIN(CAST(custom_value AS UNSIGNED)) as min_c, MAX(CAST(custom_value AS UNSIGNED)) as max_c')
                ->first();

            $mins = array_filter([
                isset($vals->min_v) ? (int) $vals->min_v : null,
                isset($customs->min_c) ? (int) $customs->min_c : null,
            ], fn($v) => null !== $v && $v > 0);
            $maxs = array_filter([
                isset($vals->max_v) ? (int) $vals->max_v : null,
                isset($customs->max_c) ? (int) $customs->max_c : null,
            ], fn($v) => null !== $v && $v > 0);

            if ( ! empty($mins)) {
                $engineCapacityRange->min_capacity = min($mins);
            }
            if ( ! empty($maxs)) {
                $engineCapacityRange->max_capacity = max($maxs);
            }
        }

        // Fallback to posts.engine_capacity if attributes yielded nothing
        if (null === $engineCapacityRange->min_capacity || null === $engineCapacityRange->max_capacity) {
            $fallback = Post::query()
                ->whereNotNull('engine_capacity')
                ->selectRaw('MIN(CAST(engine_capacity AS UNSIGNED)) as min_capacity, MAX(CAST(engine_capacity AS UNSIGNED)) as max_capacity')
                ->first();
            $engineCapacityRange = (object) [
                'min_capacity' => $engineCapacityRange->min_capacity ?? ($fallback->min_capacity ?? 0),
                'max_capacity' => $engineCapacityRange->max_capacity ?? ($fallback->max_capacity ?? 0),
            ];
        }

        $batteryCapacityRange = (object) ['min_capacity' => null, 'max_capacity' => null];
        $battery = Post::query()
            ->whereNotNull('battery_capacity')
            ->selectRaw('MIN(CAST(battery_capacity AS UNSIGNED)) as min_capacity, MAX(CAST(battery_capacity AS UNSIGNED)) as max_capacity')
            ->first();
        $batteryCapacityRange = (object) [
            'min_capacity' => $battery?->min_capacity ?? 0,
            'max_capacity' => $battery?->max_capacity ?? 0,
        ];

        // Mileage range from Variant Attribute Values (fallback to posts if not found)
        $mileageAttrIds = Attribute::query()
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->whereIn('slug', ['mileage'])
                    ->orWhereIn('name', ['Mileage']);
            })
            ->pluck('id');

        if ($mileageAttrIds->isNotEmpty()) {
            $mVals = AttributeValue::query()
                ->whereIn('attribute_id', $mileageAttrIds)
                ->whereNotNull('value')
                ->selectRaw('MIN(CAST(value AS UNSIGNED)) as min_v, MAX(CAST(value AS UNSIGNED)) as max_v')
                ->first();
            $mCustoms = VariantAttributeValue::query()
                ->whereIn('attribute_id', $mileageAttrIds)
                ->whereNotNull('custom_value')
                ->selectRaw('MIN(CAST(custom_value AS UNSIGNED)) as min_c, MAX(CAST(custom_value AS UNSIGNED)) as max_c')
                ->first();

            $mMin = array_filter([
                isset($mVals->min_v) ? (int) $mVals->min_v : null,
                isset($mCustoms->min_c) ? (int) $mCustoms->min_c : null,
            ], fn($v) => null !== $v && $v >= 0);
            $mMax = array_filter([
                isset($mVals->max_v) ? (int) $mVals->max_v : null,
                isset($mCustoms->max_c) ? (int) $mCustoms->max_c : null,
            ], fn($v) => null !== $v && $v >= 0);

            if ( ! empty($mMin)) {
                $mileageRange->min_mileage = min($mMin);
            }
            if ( ! empty($mMax)) {
                $mileageRange->max_mileage = max($mMax);
            }
        }

        /** -------------------------
         *  Attributes
         *  -------------------------
         */


        $colors = Color::query()
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'value','is_default','sort_order']);

        // Number of doors list aggregated from attribute values, variant customs, and posts
        $doorsAttrIds = Attribute::query()
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->whereIn('slug', ['number-of-doors', 'no-of-doors', 'no.-of-doors', 'doors'])
                    ->orWhereIn('name', ['Number of Doors', 'No of Doors', 'Doors']);
            })
            ->pluck('id');

        $doorValues = collect();
        if ($doorsAttrIds->isNotEmpty()) {
            $doorValues = $doorValues->merge(
                AttributeValue::query()
                    ->whereIn('attribute_id', $doorsAttrIds)
                    ->whereNotNull('value')
                    ->pluck('value')
                    ->map(fn($v) => (int) preg_replace('/\D/', '', (string) $v))
                    ->filter(fn($v) => $v > 0),
            )->merge(
                VariantAttributeValue::query()
                    ->whereIn('attribute_id', $doorsAttrIds)
                    ->whereNotNull('custom_value')
                    ->pluck('custom_value')
                    ->map(fn($v) => (int) preg_replace('/\D/', '', (string) $v))
                    ->filter(fn($v) => $v > 0),
            );
        }
        $doorValues = $doorValues->merge(
            Post::query()->whereNotNull('no_of_doors')->pluck('no_of_doors')->map(fn($v) => (int) $v)->filter(fn($v) => $v > 0),
        );
        $numberOfDoors = $doorValues->unique()->sort()->values()->all();

        // Seating capacity list aggregated from attribute values, variant customs, and posts
        $seatsAttrIds = Attribute::query()
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->whereIn('slug', ['seating-capacity', 'seat-capacity', 'seats'])
                    ->orWhereIn('name', ['Seating Capacity', 'Seat Capacity', 'Seats']);
            })
            ->pluck('id');
        $seatValues = collect();
        if ($seatsAttrIds->isNotEmpty()) {
            $seatValues = AttributeValue::query()
                ->whereIn('attribute_id', $seatsAttrIds)
                ->whereNotNull('value')
                ->get(['id','name','value']);
        }
        $seatingCapacity = $seatValues->unique();

        /** -------------------------
         *  Filter Isolation
         *  -------------------------
         */
        $allFilters = (array) $request->input('filter', []);

        // ONLY slug-based make filter
        $modelFilters = Arr::only($allFilters, ['make']);

        if ( ! array_key_exists('make', $modelFilters) && $request->query('make')) {
            $modelFilters['make'] = $request->query('make');
        }

        $cityFilters = Arr::only($allFilters, ['province_ids']);
        $areaFilters = Arr::only($allFilters, ['city_ids']);

        $modelsRequest = $request->duplicate(['filter' => $modelFilters], null, null, null, null, $request->server->all());
        $citiesRequest = $request->duplicate(['filter' => $cityFilters], null, null, null, null, $request->server->all());
        $areasRequest  = $request->duplicate(['filter' => $areaFilters], null, null, null, null, $request->server->all());

        /** -------------------------
         *  Models (slug-based make)
         *  -------------------------
         */
        $models = QueryBuilder::for(VehicleModel::class, $modelsRequest)
            ->allowedFilters([
                AllowedFilter::callback('make', function ($query, $value): void {
                    $slugs = is_array($value)
                        ? $value
                        : array_filter(explode(',', (string) $value));

                    if ( ! empty($slugs)) {
                        $query->whereHas('make', function ($q) use ($slugs): void {
                            $q->whereIn('slug', $slugs);
                        });
                    }
                }),
            ])
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'make_id', 'is_default']);

        /** -------------------------
         *  Cities
         *  -------------------------
         */
        $cities = QueryBuilder::for(City::class, $citiesRequest)
            ->allowedFilters([
                AllowedFilter::callback('province_ids', function ($query, $value): void {
                    $province_ids = is_array($value)
        ? $value
        : array_filter(
            array_map('trim', explode(',', (string) $value)),
            fn($v) => '' !== $v,
        );
                    if ( ! empty($province_ids)) {
                        $query->whereIn('province_id', $province_ids);
                    }
                }),
            ])
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'province_id', 'is_default','sort_order']);

        /** -------------------------
         *  Areas
         *  -------------------------
         */
        $areas = QueryBuilder::for(Area::class, $areasRequest)
            ->allowedFilters([
                AllowedFilter::callback('city_ids', function ($query, $value): void {
                    $city_ids = explode(',', (string) $value);
                    if ( ! empty($city_ids)) {
                        $query->whereIn('city_id', $city_ids);
                    }
                }),
            ])
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'city_id','is_default','sort_order']);

        /** -------------------------
         *  Response
         *  -------------------------
         */
        return response()->json([
            'data' => [
                'makes' => Make::query()
                    ->where('is_active', true)
                    ->orderByDesc('is_default')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'name', 'slug', 'is_default']),

                'models' => $models,

                'provinces' => Province::query()
                    ->where('is_active', true)
                    ->orderByDesc('is_default')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'name', 'slug', 'is_default','sort_order']),

                'cities' => $cities,

                'areas' => $areas,

                'registered_in' => City::query()
                    ->where('is_active', true)
                    ->orderByDesc('is_default')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'name', 'slug', 'province_id', 'is_default']),

                'years' => range(Carbon::now()->year, 1950),

                'transmissions' => ['Manual','Automatic'],
                'engine_types'  => ['petrol', 'hybrid', 'diesel', 'cng', 'electric'],
                'fuel_types'    => ['petrol', 'diesel', 'cng', 'electric'],
                'assemblies'    => ['local', 'imported'],
                'seller_types'  => ['individual', 'dealer', 'company'],
                'ad_types'      => ['normal', 'featured'],

                'body_types' => SubCategory::query()
                    ->where('is_active', true)
                    ->where('status', SubCategoryStatus::ACTIVE)
                    ->orderBy('name')
                    ->get(['id', 'name', 'slug']),

                'colors' => $colors,

                'price_range' => [
                    'min' => $priceRange->min_price ?? 0,
                    'max' => $priceRange->max_price ?? 0,
                ],

                'mileage_range' => [
                    'min' => $mileageRange->min_mileage ?? 0,
                    'max' => $mileageRange->max_mileage ?? 0,
                ],

                'engine_capacity_range' => [
                    'min' => $engineCapacityRange->min_capacity ?? 0,
                    'max' => $engineCapacityRange->max_capacity ?? 0,
                ],

                'battery_capacity_range' => [
                    'min' => $batteryCapacityRange->min_capacity ?? 0,
                    'max' => $batteryCapacityRange->max_capacity ?? 0,
                ],

                'number_of_doors'  => $numberOfDoors,
                'seating_capacity' => $seatingCapacity,
            ],
        ]);
    }
}
