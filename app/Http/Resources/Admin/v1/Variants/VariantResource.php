<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Variants;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VariantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $variant = $this->resource;
        $id = (string) ( $variant->id);

        $attributes = [
            'id' => $variant->id,
            'title' => $variant->name,
            'slug' => $variant->slug,
            'price' => (float) $variant->price,
            'currency' => $variant->currency,
            'status' => $variant->status,
            'launch_year' => $variant->launch_year,
            'is_active' => (bool) $variant->is_active,
            'is_default' => (bool) $variant->is_default,
            'sort_order' => (int) $variant->sort_order,
            'created_at' => $variant->created_at,
            'updated_at' => $variant->updated_at,
            'deleted_at' => $variant->deleted_at?->toDateTimeString(),
        ];

        return [
            'id' => $id,
            'type' => 'variants',
            'attributes' => $attributes,
            'relationships' => [
                'make' => $this->whenLoaded('vehicleModel', function () use ($variant) {
                    $vm = $variant->vehicleModel;
                    if ($vm && $vm->relationLoaded('make') && $vm->make) {
                        $m = $vm->make;
                        return [ 'id' => (string) $m->id, 'name' => $m->name ];
                    }
                    return null;
                }),
                'model' => $this->whenLoaded('vehicleModel', function () use ($variant) {
                    $vm = $variant->vehicleModel;
                    return $vm ? [ 'id' => (string) $vm->id, 'name' => $vm->name ] : null;
                }),
                'sub_category' => $this->whenLoaded('subCategory', function () use ($variant) {
                    $sc = $variant->subCategory;
                    return $sc ? [ 'id' => (string) $sc->id, 'name' => $sc->name ] : null;
                }),
                'medias' => $this->whenLoaded('medias', function () use ($variant) {
                    $medias = $variant->medias->sortBy('sort_order')->groupBy('display_name');
                    $returned_medias = [];
                    foreach ($medias as $key => $media) {
                        foreach ($media as $key1 => $value) {
                            $returned_medias[$key][$key1] = [
                                'id' => (string) $value->id,
                                'name' => $value->display_name,
                                'type' => $value->type,
                                'thumbnail_url' => $value->is_thumbnail ? $value->path : null,
                                'image_url' => !$value->is_thumbnail ? $value->path : null,
                                'sort_order' => $value->sort_order,
                            ];
                        }
                    }
                    return $returned_medias;
                }),
            ],
            'links' => [
                'self' => route('admin-v1:variants:index', ['id' => $id]),
            ],
        ];
    }
}
