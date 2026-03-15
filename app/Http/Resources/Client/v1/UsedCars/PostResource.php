<?php

declare(strict_types=1);

namespace App\Http\Resources\Client\v1\UsedCars;

use Illuminate\Http\Resources\Json\JsonResource;

final class PostResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'reference_id' => $this->reference_id,
            'url' => "/used-cars/{$this->slug}-{$this->reference_id}",
            'name' => $this->name,
            'slug' => $this->slug,
            'year' => $this->year,
            'image' => $this->medias->count() ? $this->medias->first()->path : '',
            'description' => $this->description,
            'price' => (float) $this->price,
            'price_formatted' => 'PKR ' . number_format((float) $this->price),
            'mileage' => $this->mileage,
            'status' => $this->status,
            'ad_type' => $this->ad_type,
            'inspection_id' => $this->inspection_id,
            'auction_id' => $this->auction_id,
            'auction_url' => $this->auction_url,
            'inspection_url' => $this->inspection_url,
            'is_auction' => (bool) ($this->auction_id || $this->auction_url),
            'is_inspection' => (bool) ($this->inspection_id || $this->inspection_url),

            // Car details
            'engine_type' => $this->engine_type,
            'engine_capacity' => $this->engine_capacity,
            'battery_capacity' => $this->battery_capacity,
            'transmission' => $this->transmission,
            'assembly' => $this->assembly,
            'fuel_type' => $this->fuel_type,
            'color' => $this->when($this->relationLoaded('color') && $this->color, fn() => [
                'id' => $this->color->id,
                'name' => $this->color->name,
                'slug' => $this->color->slug,
                'value' => $this->color->value,
            ]),
            'seat_capacity' => $this->seat_capacity,
            'no_of_doors' => $this->no_of_doors,

            // Contact information
            'phone_number' => $this->phone_number,
            'whatsapp_no' => $this->whatsapp_no,
            'email' => $this->email,
            'show_my_number' => (bool) $this->show_my_number,

            // Dates
            'post_expiry_date' => $this->post_expiry_date?->format('Y-m-d'),
            'feature_expiry_date' => $this->feature_expiry_date?->format('Y-m-d'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),

            // Relationships
            'variant' => $this->when($this->relationLoaded('variant') && $this->variant, fn() => [
                'id' => $this->variant->id,
                'name' => $this->variant->name,
                'slug' => $this->variant->slug,
                'model' => $this->when($this->variant->relationLoaded('vehicleModel') && $this->variant->vehicleModel, fn() => [
                    'id' => $this->variant->vehicleModel->id,
                    'name' => $this->variant->vehicleModel->name,
                    'slug' => $this->variant->vehicleModel->slug,
                    'make' => $this->when($this->variant->vehicleModel->relationLoaded('make') && $this->variant->vehicleModel->make, fn() => [
                        'id' => $this->variant->vehicleModel->make->id,
                        'name' => $this->variant->vehicleModel->make->name,
                        'slug' => $this->variant->vehicleModel->make->slug,
                    ]),
                ]),
            ]),

            'vehicle_model' => $this->when($this->relationLoaded('vehicleModel') && $this->vehicleModel, fn() => [
                'id' => $this->vehicleModel->id,
                'name' => $this->vehicleModel->name,
                'slug' => $this->vehicleModel->slug,
                'make' => $this->when($this->vehicleModel->relationLoaded('make') && $this->vehicleModel->make, fn() => [
                    'id' => $this->vehicleModel->make->id,
                    'name' => $this->vehicleModel->make->name,
                    'slug' => $this->vehicleModel->make->slug,
                ]),
            ]),

            'area' => $this->when($this->relationLoaded('area') && $this->area, fn() => [
                'id' => $this->area->id,
                'name' => $this->area->name,
                'slug' => $this->area->slug,
                'city' => $this->when($this->area->relationLoaded('city') && $this->area->city, fn() => [
                    'id' => $this->area->city->id,
                    'name' => $this->area->city->name,
                    'slug' => $this->area->city->slug,
                    'province' => $this->when($this->area->city->relationLoaded('province') && $this->area->city->province, fn() => [
                        'id' => $this->area->city->province->id,
                        'name' => $this->area->city->province->name,
                        'slug' => $this->area->city->province->slug,
                    ]),
                ]),
            ]),

            'registered_city' => $this->when($this->relationLoaded('registeredCity') && $this->registeredCity, fn() => [
                'id' => $this->registeredCity->id,
                'name' => $this->registeredCity->name,
                'slug' => $this->registeredCity->slug,
            ]),

            'registered_province' => $this->when($this->relationLoaded('registeredProvince') && $this->registeredProvince, fn() => [
                'id' => $this->registeredProvince->id,
                'name' => $this->registeredProvince->name,
                'slug' => $this->registeredProvince->slug,
            ]),

            'user' => $this->when($this->relationLoaded('user') && $this->user, fn() => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),

            'feature_media' => $this->when($this->relationLoaded('featureMedia') && $this->featureMedia, fn() => [
                'id' => $this->featureMedia->id,
                'url' => $this->featureMedia->path,
                'name' => $this->featureMedia->name,
            ]),

            'medias' => $this->when($this->relationLoaded('medias'), function () {
                $collection = $this->medias->sortBy('sort_order') ?: collect();
                // Exclude feature media if present to avoid duplication
                if ($this->relationLoaded('featureMedia') && $this->featureMedia) {
                    $featureId = (int) $this->featureMedia->id;
                    $collection = $collection->reject(fn($m) => (int) $m->id === $featureId);
                }
                return $collection->map(fn($m) => [
                    'id' => $m->id,
                    'ulid' => $m->ulid,
                    'url' => $m->path,
                    'name' => $m->name,
                    'sort_order' => $m->sort_order,
                ])->values();
            }),

            'attributes' => $this->when($this->relationLoaded('attributeValues'), function () {
                $grouped = $this->attributeValues->groupBy('attribute_id');
                return $grouped->map(function ($items, $attributeId) {
                    $valueIds = $items->pluck('attribute_value_id')->filter()->values()->all();
                    $custom = $items->pluck('value')->filter(fn($v) => null !== $v && '' !== $v)->first();

                    return [
                        'id' => (int) $attributeId,
                        'attribue_value_ids' => array_map('intval', $valueIds),
                        'custum_value' => $custom,
                    ];
                })->values();
            }),

            'description_tips' => $this->when($this->relationLoaded('descriptionTips'), fn() => $this->descriptionTips
                ->map(fn($tip) => [
                    'id' => $tip->id,
                    'content' => $tip->content,
                    'content_name' => $tip->content_name,
                    'is_default' => (bool) $tip->is_default,
                    'is_active' => (bool) $tip->is_active,
                ])
                ->values()),
        ];
    }
}
