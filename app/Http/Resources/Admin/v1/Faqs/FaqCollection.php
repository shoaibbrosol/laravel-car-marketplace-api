<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Faqs;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

final class FaqCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => FaqResource::collection($this->collection),
            'meta' => [
                'current_page' => method_exists($this->resource, 'currentPage') ? $this->resource->currentPage() : null,
                'per_page' => method_exists($this->resource, 'perPage') ? $this->resource->perPage() : null,
                'total' => method_exists($this->resource, 'total') ? $this->resource->total() : $this->collection->count(),
            ],
        ];
    }
}
