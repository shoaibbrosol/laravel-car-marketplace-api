<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\VariantAttributeValues;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\v1\Attributes\AttributeResource;
use App\Http\Resources\Admin\v1\AttributeValues\AttributeValueResource;

/** @mixin \App\Models\VariantAttributeValue */
class VariantAttributeValueResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $vav = $this->resource;

        $attributes = [
            'id' => $vav->id,
            'variant_id' => $vav->variant_id,
            'attribute_id' => $vav->attribute_id,
            'attribute_value_id' => $vav->attribute_value_id,
            'custom_value' => $vav->custom_value,
            'created_at' => $vav->created_at,
            'updated_at' => $vav->updated_at,
        ];

        return [
            'id' => (string) $vav->id,
            'type' => 'VariantAttributeValues',
            'attributes' => $attributes,
            'relationships' => [
                'attribute' => [
                    'data' => AttributeResource::make($this->whenLoaded('attribute')),
                ],
                'attribute_value' => [
                    'data' => AttributeValueResource::make($this->whenLoaded('attributeValue')),
                ],
            ],
            'links' => [
                'self' => null,
            ],
        ];
    }
}
