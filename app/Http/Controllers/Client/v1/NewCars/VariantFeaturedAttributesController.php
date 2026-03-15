<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\NewCars;

use App\Enums\Admin\v1\AttributeType;
use App\Models\Attribute;
use App\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

final class VariantFeaturedAttributesController extends BaseController
{
    public function __invoke(Variant $variant): JsonResponse
    {
        $variant->load(['variantAttributeValues.attribute', 'variantAttributeValues.attributeValue']);

        $transmission = null;
        $engineType = null;
        $engineCapacity = null;
        $batteryCapacity = null;
        $assembly = null;
        foreach ($variant->variantAttributeValues ?? [] as $vav) {
            $attr = $vav->attribute;
            if ( ! $attr) {
                continue;
            }

            $val = null !== $vav->attributeValue
                ? $vav->attributeValue->name
                : ('1' === $vav->custom_value || '0' === $vav->custom_value
                    ? ('1' === $vav->custom_value ? 'Yes' : 'No')
                    : $vav->custom_value);

            $attrName = (string) ($attr->name ?? '');
            $attrSlug = (string) ($attr->slug ?? '');

            if (null === $transmission && ('Transmission' === $attrName || 'transmission' === $attrSlug)) {
                $transmission = $val;
            } elseif (null === $engineType && ('Fuel Type' === $attrName || 'fuel-type' === $attrSlug || 'engine-type' === $attrSlug)) {
                $engineType = $val;
            } elseif (null === $engineCapacity && ('Displacement' === $attrName || 'displacement' === $attrSlug || 'engine-capacity' === $attrSlug)) {
                $engineCapacity = $val;
            } elseif (null === $batteryCapacity && ('Battery Capacity' === $attrName || 'battery-capacity' === $attrSlug)) {
                $batteryCapacity = $val;
            } elseif (null === $assembly && ('Assembly' === $attrName || 'assembly' === $attrSlug)) {
                $assembly = $val;
            }
        }

        $attributes = Attribute::query()
            ->where('type', AttributeType::FEATURE->value)
            ->where('is_active', true)
            ->whereExists(function ($q) use ($variant): void {
                $q->from('sub_category_attributes as sca')
                    ->whereColumn('sca.attribute_id', 'attributes.id')
                    ->where('sca.sub_category_id', (int) $variant->sub_category_id);
            })
            ->with(['attributeValues' => function ($q): void {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        $selected = $variant->variantAttributeValues->groupBy('attribute_id');

        $data = $attributes->map(function ($attr) use ($selected) {
            $sel = $selected->get($attr->id) ?? collect();
            $valueIds = $sel->pluck('attribute_value_id')->filter()->values()->map(fn($v) => (int) $v)->all();
            $custom = $sel->pluck('custom_value')->filter(fn($v) => null !== $v && '' !== $v)->first();

            return [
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
                'selected' => [
                    'attribute_value_ids' => $valueIds,
                    'custom_value' => $custom,
                ],
            ];
        })->values();

        return response()->json([
            'variant_id' => (int) $variant->id,
            'engine_type' => $engineType,
            'transmission' => $transmission,
            'engine_capacity' => $engineCapacity,
            'battery_capacity' => $batteryCapacity,
            'assembly' => $assembly ?? 'local',
            'attributes' => $data,
        ]);
    }
}
