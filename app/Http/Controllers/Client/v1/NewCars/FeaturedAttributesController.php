<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Enums\Admin\v1\AttributeType;
use App\Models\Attribute;
use App\Models\SubCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class FeaturedAttributesController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $subCategoryIds = [];
        $subCategoryId = $request->integer('sub_category_id');
        $subCategorySlug = (string) $request->query('sub_category_slug', '');
        $subCategorySlugs = (string) $request->query('sub_category_slugs', '');

        if ('' !== $subCategorySlugs) {
            $slugs = array_values(array_unique(array_filter(array_map('trim', explode(',', $subCategorySlugs)), static fn ($v) => '' !== $v)));

            if ([] !== $slugs) {
                $subCats = SubCategory::query()
                    ->whereIn('slug', $slugs)
                    ->get(['id', 'slug']);

                $foundSlugs = $subCats->pluck('slug')->all();
                $missingSlugs = array_values(array_diff($slugs, $foundSlugs));

                if ([] !== $missingSlugs) {
                    return response()->json([
                        'error' => [
                            'code' => 'NOT_FOUND',
                            'message' => 'One or more sub-categories not found for given slugs.',
                            'missing_slugs' => $missingSlugs,
                        ],
                    ], 404);
                }

                $subCategoryIds = $subCats->pluck('id')->map(static fn ($id) => (int) $id)->all();
            }
        } elseif ('' !== $subCategorySlug) {
            // Prefer slug when provided
            $subCat = SubCategory::query()->where('slug', $subCategorySlug)->first();
            if ( ! $subCat) {
                return response()->json([
                    'error' => [
                        'code' => 'NOT_FOUND',
                        'message' => 'Sub-category not found for given slug.',
                    ],
                ], 404);
            }
            $subCategoryIds = [(int) $subCat->id];
        } elseif ($subCategoryId) {
            $subCategoryIds = [(int) $subCategoryId];
        }

        $query = Attribute::query()
            ->where('type', AttributeType::FEATURE->value)
            ->where('is_active', true)
            ->with(['attributeValues' => function ($q): void {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order');

        if ([] !== $subCategoryIds) {
            $query->whereExists(function ($q) use ($subCategoryIds): void {
                $q->from('sub_category_attributes as sca')
                    ->whereColumn('sca.attribute_id', 'attributes.id')
                    ->whereIn('sca.sub_category_id', $subCategoryIds);
            });
        }

        $attributes = $query->get();

        $data = $attributes->map(fn($attr) => [
            'id' => (int) $attr->id,
            'name' => $attr->name,
            'slug' => $attr->slug,
            'input_type' => $attr->input_type,
            'is_required' => (bool) $attr->is_required,
            'field_length' => (int) ($attr->field_length ?? 0),
            'values' => $attr->attributeValues->map(fn($v) => [
                'id' => (int) $v->id,
                'name' => $v->name,
                'value' => $v->value,
            ])->values(),
        ])->values();

        return response()->json([
            'attributes' => $data,
        ]);
    }
}
