<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Faqs;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class FaqResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'Faqs',
            'attributes' => [
                'question' => $this->resource->question,
                'answer' => $this->resource->answer,
                'is_active' => $this->resource->is_active,
                'is_default' => $this->resource->is_default,
                'sort_order' => $this->resource->sort_order,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at?->toDateTimeString(),
            ],
            'links' => [
                'self' => route('admin-v1:faqs:show', $this->resource),
            ],
        ];
    }
}
