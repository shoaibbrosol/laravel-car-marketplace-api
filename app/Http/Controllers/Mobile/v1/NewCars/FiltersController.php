<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\NewCars;

use App\Models\Category;
use App\Models\Make;
use App\Models\SubCategory;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;

final class FiltersController extends BaseController
{
    public function __invoke(Request $request)
    {
        $makeSlug = (string) $request->query('make', '');

        $makes = Make::query()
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

        $modelsQuery = VehicleModel::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($makeSlug !== '') {
            $modelsQuery->whereHas('make', function ($q) use ($makeSlug) {
                $q->where('slug', $makeSlug)->where('is_active', true);
            });
        }

        $models = $modelsQuery->get(['id','name','slug'])
            ->values();

        // Categories: Only active and sorted; if you want only "New Cars", filter by slug
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id','name','slug'])
            ->values();

        // Subcategories: active and sorted; include icon and attach dummy if missing
        $subcategories = SubCategory::query()
            ->with(['media'])
            ->where('is_active', true)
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