<?php

declare(strict_types=1);

namespace App\Http\Resources\Client\v1\NewCars;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

final class ModelResource extends JsonResource
{
    private array $includes;
    private Collection $variants;

    public function __construct($model, $variants, array|string|null $includes = null)
    {
        parent::__construct($model);
        $list = is_string($includes) ? explode(',', $includes) : (array) $includes;
        $this->includes = array_values(array_filter(array_map('trim', $list ?: ['media', 'variants', 'overview', 'specs', 'breadcrumbs'])));
        $this->variants = collect($variants);
    }

    public function toArray($request): array
    {
        $model = $this->resource;
        $make = optional($model->make);

        $media = in_array('media', $this->includes, true) ? $this->aggregateMedia() : [];
        $price = $this->aggregatePriceRange();
        $aggregates = $this->aggregateKeyAttributes();
        $colors = $this->aggregateColors();
        $breadcrumbs = in_array('breadcrumbs', $this->includes, true) ? [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'New Cars', 'href' => '/new-cars'],
            ['label' => (string) $make->name, 'href' => '/new-cars/' . (string) $make->slug],
            ['label' => (string) $model->name, 'href' => '/new-cars/' . (string) $make->slug . '/' . (string) $model->slug],
        ] : [];

        $overview = [];
        if (in_array('overview', $this->includes, true)) {
            $overview = [
                '<h3><strong>Model Overview</strong></h3><p>This is placeholder content describing the model highlights, design, and key selling points.</p>',
                '<h3><strong>Performance</strong></h3><p>Dummy text about engine performance, handling, and driving dynamics to be replaced with real content.</p>',
                '<h3><strong>Comfort & Technology</strong></h3><p>Sample copy for interior features, infotainment, and safety technologies.</p>',
            ];
        }

        $variantsTable = in_array('variants', $this->includes, true)
            ? $this->buildVariantsTable((string) $make->slug, (string) $model->slug)
            : [];

        $specSummary = in_array('specs', $this->includes, true)
            ? $this->buildSpecsSummary($aggregates)
            : [];

        return [
            'id' => (string) $model->id,
            'type' => 'model',
            'attributes' => [
                'title' => trim(((string) $make->name) . ' ' . (string) $model->name),
                'description' => $model->description,
                'detail_description' => $model->detail_description,
                'slug' => (string) $model->slug,
                'year' => $model->year,
                'price_min' => $price['min_amount'],
                'price_max' => $price['max_amount'],
                'price_human' => $price['human'],
                'mileage_km_per_l_min' => $aggregates['mileage_min'],
                'mileage_km_per_l_max' => $aggregates['mileage_max'],
                'transmissions' => array_values($aggregates['transmissions']),
                'fuel_types' => array_values($aggregates['fuel_types']),
                'engine_cc_min' => $aggregates['engine_cc_min'],
                'engine_cc_max' => $aggregates['engine_cc_max'],
            ],
            'relationships' => [
                'make' => [
                    'id' => (string) ($make->id ?? ''),
                    'name' => (string) ($make->name ?? ''),
                    'slug' => (string) ($make->slug ?? ''),
                    'icon' => (optional($make->media)->path) ?: ($make->icon ?: Storage::disk('s3')->url('/make/dummy.png')),
                ],
            ],
            'includes' => [
                'media' => $media,
                'variants_table' => $variantsTable,
                'specs_summary' => $specSummary,
                'colors' => $colors,
                'breadcrumbs' => $breadcrumbs,
                'overview' => $overview,
                'cta' => [
                    'used_for_sale' => [
                        'label' => 'Used ' . (string) $model->name . ' for Sale',
                        'href' => '/used-cars/' . (string) $make->slug . '/' . (string) $model->slug,
                    ],
                ],
            ],
        ];
    }

    private function aggregateColors(): array
    {
        $colors = [];
        foreach ($this->variants as $variant) {
            foreach (($variant->variantAttributeValues ?? []) as $vav) {
                $attr = $vav->attribute;
                if (! $attr) {
                    continue;
                }
                $attrName = mb_strtoupper((string) ($attr->name ?? ''));
                if (false !== mb_stripos($attrName, 'COLOR')) {
                    // Build color entry with both name and value
                    $name = null;
                    $value = null;
                    if (null !== $vav->attributeValue) {
                        $name = $vav->attributeValue->name ?? null;
                        $value = $vav->attributeValue->value ?? null;
                    } else {
                        $name = $vav->custom_value ?? null;
                        $value = null;
                    }
                    if (is_string($name)) {
                        $name = trim($name);
                    }
                    if (is_string($value)) {
                        $value = trim($value);
                    }
                    // Filter out placeholders
                    $isEmpty = (null === $name || '' === $name);
                    $isBoolLike = in_array($name, ['0', '1', 'true', 'false', 'yes', 'no'], true);
                    $isPureNumber = is_string($name) && 1 === preg_match('/^\d+(?:\.\d+)?$/', $name);
                    if (! $isEmpty && ! $isBoolLike && ! $isPureNumber) {
                        $key = mb_strtolower((string) $name) . '|' . (string) ($value ?? '');
                        $colors[$key] = [
                            'name' => (string) $name,
                            'value' => $value,
                        ];
                    }
                }
            }
        }
        // Already de-duplicated by composite key
        return array_values($colors);
    }

    private function aggregateMedia(): array
    {
        $items = [];
        $model = $this->resource;
        $modelMedias = collect($model->medias ?? []);
        foreach ($modelMedias as $m) {
            $items[] = [
                'id' => (int) $m->id,
                'kind' => 'video' === $m->type ? 'video' : 'image',
                'title' => $m->display_name ?? $m->name,
                'url' => $m->path,
                'featured' => (bool) ($m->is_thumbnail ?? false),
                'sort_order' => (int) ($m->sort_order ?? 0),
            ];
        }
        if (empty($items)) {
            $items[] = [
                'id' => 0,
                'kind' => 'image',
                'title' => 'Placeholder',
                'url' => Storage::disk('s3')->url('/make/dummy.png'),
                'featured' => true,
                'sort_order' => 0,
            ];
        }
        usort($items, fn($a, $b) => ($b['featured'] <=> $a['featured']) ?: ($a['sort_order'] <=> $b['sort_order']));
        return $items;
    }

    private function aggregatePriceRange(): array
    {
        $prices = $this->variants->pluck('price')->filter(fn($p) => null !== $p)->map(fn($p) => (float) $p)->values();
        if ($prices->isEmpty()) {
            return ['min_amount' => null, 'max_amount' => null, 'human' => null];
        }
        $min = $prices->min();
        $max = $prices->max();
        $human = $min === $max ? $this->formatPricePKR($min) : ($this->formatPricePKR($min) . ' - ' . $this->formatPricePKR($max));
        return ['min_amount' => $min, 'max_amount' => $max, 'human' => $human];
    }

    private function aggregateKeyAttributes(): array
    {
        $transmissions = [];
        $fuelTypes = [];
        $engineVals = [];
        $mileages = [];

        foreach ($this->variants as $variant) {
            foreach (($variant->variantAttributeValues ?? []) as $vav) {
                $attr = $vav->attribute;
                if (! $attr) {
                    continue;
                }
                $valName = null !== $vav->attributeValue ? $vav->attributeValue->name : ('1' === $vav->custom_value || '0' === $vav->custom_value ? ('1' === $vav->custom_value ? 'Yes' : 'No') : $vav->custom_value);
                if ('Transmission' === $attr->name && null !== $valName) {
                    $transmissions[$valName] = $valName;
                } elseif ('Fuel Type' === $attr->name && null !== $valName) {
                    $fuelTypes[$valName] = $valName;
                } elseif ('Displacement' === $attr->name && null !== $valName) {
                    $num = null;
                    if (is_numeric($valName)) {
                        $num = (float) $valName;
                    } else {
                        if (preg_match('/([0-9]+(?:\\.[0-9]+)?)/', (string) $valName, $m)) {
                            $num = (float) $m[1];
                        }
                    }
                    if (null !== $num) {
                        $engineVals[] = (int) round($num);
                    }
                } elseif (null !== $valName) {
                    $nameUpper = mb_strtoupper((string) ($attr->name ?? ''));
                    if (in_array($nameUpper, ['MILEAGE (KM/L)', 'MILEAGE', 'MILEAGE (KM/LITER)'], true)) {
                        $valStr = (string) $valName;
                        if (is_numeric($valStr)) {
                            $mileages[] = (float) $valStr;
                        } else {
                            if (preg_match_all('/([0-9]+(?:\\.[0-9]+)?)/', $valStr, $matches) && ! empty($matches[1])) {
                                foreach ($matches[1] as $numStr) {
                                    $mileages[] = (float) $numStr;
                                }
                            }
                        }
                    }
                }
            }
        }

        return [
            'transmissions' => $transmissions,
            'fuel_types' => $fuelTypes,
            'engine_cc_min' => empty($engineVals) ? null : min($engineVals),
            'engine_cc_max' => empty($engineVals) ? null : max($engineVals),
            'mileage_min' => empty($mileages) ? null : min($mileages),
            'mileage_max' => empty($mileages) ? null : max($mileages),
        ];
    }

    private function buildVariantsTable(string $makeSlug, string $modelSlug): array
    {
        $rows = [];
        foreach ($this->variants as $variant) {
            $specs = ['engine_cc' => null, 'transmission' => null, 'fuel_type' => null];
            $mileage = null;
            $features = [];
            foreach (($variant->variantAttributeValues ?? []) as $vav) {
                $attr = $vav->attribute;
                if (! $attr) {
                    continue;
                }
                $value = null !== $vav->attributeValue ? $vav->attributeValue->name : $vav->custom_value;
                if ('Displacement' === $attr->name) {
                    $specs['engine_cc'] = $value;
                } elseif ('Transmission' === $attr->name) {
                    $specs['transmission'] = $value;
                } elseif ('Fuel Type' === $attr->name) {
                    $specs['fuel_type'] = $value;
                } elseif (isset($attr->name) && (false !== mb_stripos($attr->name, 'mileage') || false !== mb_stripos($attr->name, 'km/l'))) {
                    $mileage = $value;
                } elseif (($attr->type ?? null) === 'feature' && ($attr->is_default ?? false)) {
                    $features[] = $attr->name;
                }
            }
            $imageUrl = null;
            $medias = collect($variant->medias ?? []);
            if ($medias->isNotEmpty()) {
                $featured = $medias->firstWhere('is_thumbnail', true) ?? $medias->first();
                $imageUrl = $featured->path ?? null;
            }
            if (null === $imageUrl) {
                $imageUrl = Storage::disk('s3')->url('/make/dummy.png');
            }
            $rows[] = [
                'variant' => [
                    'id' => (string) $variant->id,
                    'name' => (string) $variant->name,
                    'slug' => (string) $variant->slug,
                    'href' => '/new-cars/' . $makeSlug . '/' . $modelSlug . '/' . (string) $variant->slug,
                    'image' => $imageUrl,
                ],
                'delivery_time' => Carbon::now()->addMonth()->toDateString(),
                'engine' => $specs['engine_cc'],
                'transmission' => $specs['transmission'],
                'fuel_type' => $specs['fuel_type'],
                'mileage' => $mileage,
                'highlighted_features' => array_slice(array_values(array_unique($features)), 0, 5),
                'price' => null !== $variant->price ? [
                    'amount' => (float) $variant->price,
                    'currency' => 'PKR',
                    'human' => $this->formatPricePKR((float) $variant->price),
                ] : null,
            ];
        }
        return $rows;
    }

    private function buildSpecsSummary(array $agg): array
    {
        return [
            'price' => [
                'min' => $agg ? null : null,
            ],
            'transmission' => array_values($agg['transmissions'] ?? []),
            'fuel_type' => array_values($agg['fuel_types'] ?? []),
            'engine_cc' => [
                'min' => $agg['engine_cc_min'],
                'max' => $agg['engine_cc_max'],
            ],
            'mileage_km_per_l' => [
                'min' => $agg['mileage_min'],
                'max' => $agg['mileage_max'],
            ],
        ];
    }

    private function formatPricePKR(float $value): string
    {
        // Format in Lacs (1 Lac = 100,000)
        if ($value >= 100000) {
            $lacs = $value / 100000;
            $formatted = rtrim(rtrim(number_format($lacs, 2), '0'), '.');
            return 'PKR ' . $formatted . ' Lacs';
        }
        return 'PKR ' . number_format((int) $value);
    }
}
