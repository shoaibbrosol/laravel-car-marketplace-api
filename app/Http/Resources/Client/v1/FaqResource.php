<?php

declare(strict_types=1);

namespace App\Http\Resources\Client\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class FaqResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'question' => $this->resource->question,
            'answer' => $this->resource->answer,
            'sort_order' => $this->resource->sort_order,
        ];
    }
}
