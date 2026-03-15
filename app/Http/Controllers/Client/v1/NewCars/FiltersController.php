<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Enums\Admin\v1\SubCategoryStatus;
use App\Models\Category;
use App\Models\Make;
use App\Models\SubCategory;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;
use Spatie\QueryBuilder\QueryBuilder;

final class FiltersController extends BaseController
{
    public function __invoke(Request $request)
    {
        // Read make filter from request (supports make or filter[make]) and allow comma-separated multi-select
        $makeSlug = (string) ($request->input('filter.make', $request->input('make', '')));
        $makeSlugs = array_values(array_filter(array_map('trim', explode(',', $makeSlug))));
        $makes = QueryBuilder::for(Make::class)
            ->with(['media'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id','name','slug','icon'])
            ->map(function ($m) {
                $media = $m->media;
                // prefer media path; fallback to existing column icon; else dummy
                $m->icon = ($media->path ?? $m->icon) ?: Storage::disk('s3')->url('/make/dummy.png');
                // keep only required fields in response
                return [
                    'id' => $m->id,
                    'name' => $m->name,
                    'slug' => $m->slug,
                    'icon' => $m->icon,
                ];
            })
            ->values();

        $modelsQuery = QueryBuilder::for(VehicleModel::class)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name');

        if ( ! empty($makeSlugs)) {
            $modelsQuery->whereHas('make', function ($q) use ($makeSlugs): void {
                $q->whereIn('slug', $makeSlugs)->where('is_active', true);
            });
        }

        $models = $modelsQuery->get(['id','name','slug'])
            ->values();

        // Categories: Only active and sorted; if you want only "New Cars", filter by slug
        $categories = QueryBuilder::for(Category::class)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id','name','slug'])
            ->values();

        // Subcategories: active and sorted; include icon and attach dummy if missing
        $subcategories = QueryBuilder::for(SubCategory::class)
            ->with(['media'])
            ->where('is_active', true)
            ->where('status', SubCategoryStatus::ACTIVE)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id','name','slug','icon'])
            ->map(function ($s) {
                $media = $s->media;
                $s->icon = ($media->path ?? $s->icon) ?: Storage::disk('s3')->url('/make/dummy.png');
                // keep only required fields in response
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'slug' => $s->slug,
                    'icon' => $s->icon,
                ];
            })
            ->values();

        // Price ranges (could be hardcoded or read from settings)
        $priceRanges = [100000, 200000, 500000, 1000000, 2000000, 5000000, 10000000, 20000000];

        return response()->json([
            'makes' => $makes,
            'models' => $models,
            'price_ranges' => $priceRanges,
            'categories' => $categories,
            'subcategories' => $subcategories,
        ]);
    }
}
