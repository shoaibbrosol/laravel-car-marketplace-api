<?php

declare(strict_types=1);

namespace App\Http\Resources\Client\v1\NewCars;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

final class MakeShowResource extends JsonResource
{
    private array $includes;
    private Collection $models;
    private Collection $variants;
    private Collection $competitors;

    public function __construct($make, $models, $variants, array|string|null $includes = null, $competitors = null)
    {
        parent::__construct($make);
        $list = is_string($includes) ? explode(',', $includes) : (array) $includes;
        $this->includes = array_values(array_filter(array_map('trim', $list ?: ['media','summary','prices','new_models','discontinued_models','competitors','breadcrumbs'])));
        $this->models = collect($models);
        $this->variants = collect($variants);
        $this->competitors = collect($competitors ?? []);
    }

    public function toArray($request): array
    {
        $make = $this->resource;

        $breadcrumbs = in_array('breadcrumbs', $this->includes, true) ? [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'New Cars', 'href' => '/new-cars'],
            ['label' => (string) $make->name, 'href' => '/new-cars/' . (string) $make->slug],
        ] : [];

        $summary = in_array('summary', $this->includes, true) ? $this->buildSummary() : null;
        $prices = in_array('prices', $this->includes, true) ? $this->buildPrices() : [];
        $newModels = in_array('new_models', $this->includes, true) ? $this->buildNewModels() : [];
        $competitors = in_array('competitors', $this->includes, true) ? $this->buildCompetitors() : [];
        $discontinuedModels = [];

        return [
            'id' => (string) $make->id,
            'type' => 'make',
            'attributes' => [
                'name' =>  $make->name,
                'title' =>  $make->name . ' ' . Carbon::now()->format('Y') . ' Car Models, Prices & Pictures in Pakistan',
                'slug' => (string) $make->slug,
                'icon' => (optional($make->media)->path) ?: ($make->icon ?: Storage::disk('s3')->url('/make/dummy.png')),
            ],
            'includes' => [
                'breadcrumbs' => $breadcrumbs,
                'summary' => $summary,
                'prices' => $prices,
                'new_models' => $newModels,
                'competitors' => $competitors,
                'discontinued_models' => $discontinuedModels,
                'cta' => [
                    'used_for_sale' => [
                        'label' => 'Used ' . (string) $make->name . ' Cars for Sale',
                        'href' => '/used-cars/' . (string) $make->slug,
                    ],
                ],
            ],
        ];
    }

    private function buildSummary(): ?array
    {
        $make = $this->resource;
        $activeModelIds = $this->models->where('is_active', true)->pluck('id')->all();
        $activeVariants = $this->variants->filter(fn($v) => in_array($v->model_id ?? optional($v->vehicleModel)->id, $activeModelIds, true));

        $prices = $activeVariants->pluck('price')->filter(fn($p) => null !== $p)->map(fn($p) => (float) $p)->values();
        $min = $prices->isEmpty() ? null : $prices->min();
        $max = $prices->isEmpty() ? null : $prices->max();

        $parts = [];
        if (null !== $min && null !== $max) {
            $parts[] = 'The prices of a ' . (string) $make->name . ' Car in Pakistan start from ' . $this->formatPricePKR($min) . ' to ' . $this->formatPricePKR($max) . '.';
        }
        $countModels = count($activeModelIds);
        $parts[] = 'There are currently ' . $countModels . ' new car models available at ' . (string) $make->name . ' dealerships across Pakistan.';

        $text = trim(implode(' ', $parts));
        return [
            'text' => '' === $text ? null : $text,
            'price_min' => $min,
            'price_max' => $max,
            'models_active_count' => $countModels,
        ];
    }

    private function buildPrices(): array
    {
        $byModel = [];
        $modelsById = $this->models->keyBy('id');
        foreach ($this->variants as $variant) {
            $modelId = $variant->model_id ?? optional($variant->vehicleModel)->id;
            if ( ! $modelId) {
                continue;
            }
            if ( ! isset($byModel[$modelId])) {
                $byModel[$modelId] = ['min' => null, 'max' => null];
            }
            $price = null !== $variant->price ? (float) $variant->price : null;
            if (null === $price) {
                continue;
            }
            $byModel[$modelId]['min'] = null === $byModel[$modelId]['min'] ? $price : min($byModel[$modelId]['min'], $price);
            $byModel[$modelId]['max'] = null === $byModel[$modelId]['max'] ? $price : max($byModel[$modelId]['max'], $price);
        }

        $rows = [];
        foreach ($byModel as $modelId => $range) {
            $model = $modelsById->get($modelId);
            if ( ! $model) {
                continue;
            }
            $rows[] = [
                'model' => [
                    'id' => (string) $model->id,
                    'name' => (string) $model->name,
                    'slug' => (string) $model->slug,
                    'href' => '/new-cars/' . (string) $this->resource->slug . '/' . (string) $model->slug,
                ],
                'price' => null === $range['min'] || null === $range['max'] ? null : [
                    'min_amount' => $range['min'],
                    'max_amount' => $range['max'],
                    'human' => $range['min'] === $range['max'] ? $this->formatPricePKR($range['min']) : $this->formatPricePKR($range['min']) . ' - ' . $this->formatPricePKR($range['max']),
                ],
            ];
        }

        usort($rows, fn($a, $b) => strcmp($a['model']['name'], $b['model']['name']));
        return $rows;
    }

    private function buildNewModels(): array
    {
        $makeSlug = (string) $this->resource->slug;
        $activeModels = $this->models->where('is_active', true)->values();
        $modelVariants = $this->variants->groupBy(fn($v) => $v->model_id ?? optional($v->vehicleModel)->id);

        $cards = [];
        foreach ($activeModels as $model) {
            $variants = ($modelVariants->get($model->id) ?? collect());

            if ($variants->isEmpty()) {
                continue;
            }
            $priceMin = null;
            $priceMax = null;
            $imageUrl = null;
            $modelMedias = collect($model->medias ?? []);
            if ($modelMedias->isNotEmpty()) {
                $thumb = $modelMedias->firstWhere('is_thumbnail', true);
                $imageUrl = ($thumb->path ?? null) ?: ($modelMedias->first()->path ?? null);
            }
            foreach ($variants as $variant) {
                if (null !== $variant->price) {
                    $p = (float) $variant->price;
                    $priceMin = null === $priceMin ? $p : min($priceMin, $p);
                    $priceMax = null === $priceMax ? $p : max($priceMax, $p);
                }
                foreach (($variant->medias ?? collect()) as $m) {
                    if (null === $imageUrl) {
                        $imageUrl = $m->path;
                    }
                    if ($m->is_thumbnail ?? false) {
                        $imageUrl = $m->path;
                        break 2;
                    }
                }
            }
            if (null === $imageUrl) {
                $imageUrl = Storage::disk('s3')->url('/make/dummy.png');
            }
            $cards[] = [
                'id' => (string) $model->id,
                'title' => (string) $model->name,
                'slug' => (string) $model->slug,
                'image' => $imageUrl,
                'href' => '/new-cars/' . $makeSlug . '/' . (string) $model->slug,
                'price' => (null === $priceMin || null === $priceMax) ? null : [
                    'min_amount' => $priceMin,
                    'max_amount' => $priceMax,
                    'human' => $priceMin === $priceMax ? $this->formatPricePKR($priceMin) : $this->formatPricePKR($priceMin) . ' - ' . $this->formatPricePKR($priceMax),
                ],
            ];
        }
        return $cards;
    }



    private function buildCompetitors(): array
    {
        $cards = [];
        foreach ($this->competitors as $make) {
            $icon = (optional($make->media)->path) ?: ($make->icon ?: Storage::disk('s3')->url('/make/dummy.png'));
            $cards[] = [
                'id' => (string) $make->id,
                'name' => (string) $make->name,
                'slug' => (string) $make->slug,
                'icon' => $icon,
                'href' => '/new-cars/' . (string) $make->slug,
            ];
        }
        return $cards;
    }

    private function selectMakeImage(): string
    {
        foreach ($this->models as $model) {
            $modelMedias = collect($model->medias ?? []);
            if ($modelMedias->isNotEmpty()) {
                $thumb = $modelMedias->firstWhere('is_thumbnail', true);
                $path = ($thumb->path ?? null) ?: ($modelMedias->first()->path ?? null);
                if ( ! empty($path)) {
                    return $path;
                }
            }
        }
        foreach ($this->variants as $variant) {
            foreach (($variant->medias ?? collect()) as $m) {
                if (($m->type ?? 'image') !== 'video' && ! empty($m->path)) {
                    return $m->path;
                }
            }
        }
        return Storage::disk('s3')->url('/make/dummy.png');
    }

    private function formatPricePKR(float $value): string
    {
        // Format in Lacs (1 Lac = 100,000)
        if ($value >= 100000) {
            $lacs = $value / 100000;
            // Trim trailing zeros for cleaner display
            $formatted = rtrim(rtrim(number_format($lacs, 2), '0'), '.');
            return 'PKR ' . $formatted . ' Lacs';
        }
        // For smaller values, show regular PKR formatting
        return 'PKR ' . number_format((int) $value);
    }
}
