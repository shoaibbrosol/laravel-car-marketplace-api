<?php

declare(strict_types=1);

namespace App\Http\Resources\Client\v1\NewCars;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

final class VariantResource extends JsonResource
{
    private array $includes;

    public function __construct($resource, array|string|null $includes = null)
    {
        parent::__construct($resource);
        $list = is_string($includes) ? explode(',', $includes) : (array) $includes;
        $this->includes = array_values(array_filter(array_map('trim', $list ?: ['media','prices','breadcrumbs','specifications','features','colors'])));
    }

    public function toArray($request): array
    {
        $variant = $this->resource;
        $make = optional(optional($variant->vehicleModel)->make);
        $model = optional($variant->vehicleModel);
        $subCategory = optional($variant->subCategory);

        $titleParts = array_filter([$make->name, $model->name, $variant->name]);
        $title = implode(' ', $titleParts);

        $priceAmount = $variant->price ? (float) $variant->price : null;
        $priceHuman = null !== $priceAmount ? $this->formatPricePKR($priceAmount) : null;

        $mileage = null;
        $transmission = null;
        $fuelType = null;
        $engineCc = null;
        $numberOfSeats = null;
        $numberOfDoors = null;
        foreach ($variant->variantAttributeValues ?? [] as $vav) {
            $attr = $vav->attribute;
            if ( ! $attr) {
                continue;
            }
            $valName = null !== $vav->attributeValue ? $vav->attributeValue->name : ('1' === $vav->custom_value || '0' === $vav->custom_value ? ('1' === $vav->custom_value ? 'Yes' : 'No') : $vav->custom_value);
            $attrSlug = $attr->slug ?? '';
            if ('Transmission' === $attr->name) {
                $transmission = $valName;
            } elseif ('Fuel Type' === $attr->name) {
                $fuelType = $valName;
            } elseif ('Displacement' === $attr->name) {
                $engineCc = $valName;
            } elseif ('seating-capacity' === $attrSlug) {
                $numberOfSeats = is_numeric($valName) ? (int) $valName : $valName;
            } elseif ('no.-of-doors' === $attrSlug) {
                $numberOfDoors = is_numeric($valName) ? (int) $valName : $valName;
            } elseif (isset($attr->name) && (false !== mb_stripos($attr->name, 'mileage') || false !== mb_stripos($attr->name, 'km/l'))) {
                // Try to coerce numeric mileage if value contains a number
                if (is_numeric($valName)) {
                    $mileage = (float) $valName;
                } else {
                    if (preg_match('/([0-9]+(?:\.[0-9]+)?)/', (string) $valName, $m)) {
                        $mileage = (float) $m[1];
                    } else {
                        $mileage = $valName; // fallback to raw string
                    }
                }
            }
        }

        $media = [];
        if (in_array('media', $this->includes, true)) {
            $media = ($variant->medias ?? collect())->map(fn($m) => [
                'id' => (int) $m->id,
                'kind' => 'video' === $m->type ? 'video' : 'image',
                'title' => $m->display_name ?? $m->name,
                'url' => $m->path,
                'featured' => (bool) ($m->is_thumbnail ?? false),
                'sort_order' => (int) ($m->sort_order ?? 0),
            ])->values()->all();
        }

        $prices = [];
        if (in_array('prices', $this->includes, true)) {
            $prices = [
                'price' => null !== $priceAmount ? [
                    'amount' => $priceAmount,
                    'currency' => 'PKR',
                    'human' => $priceHuman,
                ] : null,
            ];
        }

        $colors = [];
        if (in_array('colors', $this->includes, true)) {
            $dedup = [];
            foreach (($variant->variantAttributeValues ?? []) as $vav) {
                $attr = $vav->attribute;
                if ( ! $attr) {
                    continue;
                }
                $nameStr = (string) ($attr->name ?? '');
                $slugStr = (string) ($attr->slug ?? '');
                $inputType = mb_strtolower((string) ($attr->input_type ?? ''));
                $isColor = (bool) preg_match('/colou?r/i', $nameStr . ' ' . $slugStr) || in_array($inputType, ['color','colour'], true);
                if ( ! $isColor) {
                    continue;
                }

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
                $isEmpty = (null === $name || '' === $name);
                $isBoolLike = in_array($name, ['0','1','true','false','yes','no'], true);
                $isPureNumber = is_string($name) && 1 === preg_match('/^\d+(?:\.\d+)?$/', $name);
                if ($isEmpty || $isBoolLike || $isPureNumber) {
                    continue;
                }

                $key = mb_strtolower((string) $name) . '|' . (string) ($value ?? '');
                $dedup[$key] = [
                    'name' => (string) $name,
                    'value' => $value,
                ];
            }
            $colors = array_values($dedup);
        }

        $specifications = [];
        $features = [];
        if (in_array('specifications', $this->includes, true) || in_array('features', $this->includes, true)) {
            $values = $variant->variantAttributeValues ?? collect();
            $by = ['specification' => [], 'feature' => []];
            foreach ($values as $vav) {
                $attr = $vav->attribute;
                if ( ! $attr) {
                    continue;
                }
                $value = null !== $vav->attributeValue ? $vav->attributeValue->name : ('1' === $vav->custom_value || '0' === $vav->custom_value ? ('1' === $vav->custom_value ? 'Yes' : 'No') : $vav->custom_value);
                $item = [
                    'attribute_id' => (string) ($attr->id),
                    'label' => $attr->name,
                    'attribute_name' => $attr->name,
                    'input_type' => $attr->input_type ?? null,
                    'section_type' => $attr->section_type ?? null,
                    'type' => $attr->type ?? null,
                    'value' => $value,
                    'sort_order' => (int) ($attr->sort_order ?? 0),
                ];
                $typeKey = 'feature' === $attr->type ? 'feature' : 'specification';
                $sectionName = $attr->section_type ?: 'General';
                if ( ! isset($by[$typeKey][$sectionName])) {
                    $by[$typeKey][$sectionName] = [];
                }
                $by[$typeKey][$sectionName][] = $item;
            }
            // Sort items within each section and build sections arrays
            $buildSections = function (array $sectionsMap, string $prefix): array {
                $sections = [];
                foreach ($sectionsMap as $name => $items) {
                    $name = trim((string) $name) ?: 'General';
                    usort($items, fn($a, $b) => ($a['sort_order'] <=> $b['sort_order']) ?: strcmp($a['label'], $b['label']));
                    $id = $prefix . '-' . mb_strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
                    $minSort = isset($items[0]['sort_order']) ? (int) $items[0]['sort_order'] : 0;
                    $sections[] = [
                        'section' => ['id' => $id, 'name' => $name, 'sort_order' => $minSort],
                        'items' => $items,
                    ];
                }
                usort($sections, function ($a, $b) {
                    $ao = $a['section']['sort_order'] ?? 0;
                    $bo = $b['section']['sort_order'] ?? 0;
                    if ($ao === $bo) {
                        return strcmp($a['section']['name'], $b['section']['name']);
                    }
                    return $ao <=> $bo;
                });
                return $sections;
            };

            if (in_array('specifications', $this->includes, true)) {
                $specifications = $buildSections($by['specification'], 'sec-spec');
            }
            if (in_array('features', $this->includes, true)) {
                $features = $buildSections($by['feature'], 'sec-feat');
            }
        }

        $breadcrumbs = [];
        if (in_array('breadcrumbs', $this->includes, true)) {
            $breadcrumbs = [
                ['label' => 'Home', 'href' => '/'],
                ['label' => 'New Cars', 'href' => '/new-cars'],
                ['label' => (string) $make->name, 'href' => '/new-cars/' . (string) $make->slug],
                ['label' => (string) $model->name, 'href' => '/new-cars/' . (string) $make->slug . '/' . (string) $model->slug],
                ['label' => (string) $variant->name, 'href' => '/new-cars/' . (string) $make->slug . '/' . (string) $model->slug . '/' . (string) $variant->slug],
            ];
        }

        return [
            'id' => (string) $variant->id,
            'type' => 'variant',
            'attributes' => [
                'title' => $title,
                'slug' => (string) $variant->slug,
                'price' => $priceAmount,
                'price_human' => $priceHuman,
                'status' => (string) ($variant->status ?? ''),
                'mileage_km_per_l' => is_numeric($mileage) ? (float) $mileage : $mileage,
                'transmission' => $transmission,
                'fuel_type' => $fuelType,
                'engine_cc' => is_numeric($engineCc) ? (int) $engineCc : $engineCc,
                'number_of_seats' => $numberOfSeats,
                'number_of_doors' => $numberOfDoors,
                'launch_year' => $variant->launch_year,
                'updated_at' => optional($variant->updated_at)?->toIso8601String(),
            ],
            'relationships' => [
                'make' => [
                    'id' => (string) ($variant->vehicleModel->make->id ?? ''),
                    'name' => (string) $make->name,
                    'slug' => (string) $make->slug,
                    'icon' => (optional($make->media)->path) ?: ($make->icon ?: Storage::disk('s3')->url('/make/dummy.png')),
                ],
                'model' => [
                    'id' => (string) ($variant->vehicleModel->id ?? ''),
                    'name' => (string) $model->name,
                    'slug' => (string) $model->slug,
                ],
                'sub_category' => [
                    'id' => (string) ($subCategory->id ?? ''),
                    'name' => (string) ($subCategory->name ?? ''),
                    'slug' => (string) ($subCategory->slug ?? ''),
                    'icon' => (optional($subCategory->media)->path) ?: (($subCategory->icon ?? null) ?: Storage::disk('s3')->url('/make/dummy.png')),
                ],
            ],
            'includes' => [
                'media' => $media,
                'prices' => $prices,
                'colors' => $colors,
                'specifications' => $specifications,
                'features' => $features,
                'breadcrumbs' => $breadcrumbs,
            ],
        ];
    }

    private function formatPricePKR(float $value): string
    {
        // Format in Lacs (1 Lac = 100,000) to align with mobile and other client resources
        if ($value >= 100000) {
            $lacs = $value / 100000;
            $formatted = rtrim(rtrim(number_format($lacs, 2), '0'), '.');
            return 'PKR ' . $formatted . ' Lacs';
        }
        return 'PKR ' . number_format((int) $value);
    }
}
