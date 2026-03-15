<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\VariantAttributeValues;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class VariantAttributeValueCollection extends ResourceCollection
{
    /**
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => VariantAttributeValueResource::collection($this->collection),
            'links' => [
                'next' => $this->nextPageUrl(),
                'prev' => $this->previousPageUrl(),
                'has_more' => $this->hasMorePages(),
            ],
            'meta' => [
                'total' => $this->total(),
                'current_page' => $this->currentPage(),
                'per_page' => $this->perPage(),
                'has_more_pages' => $this->hasMorePages(),
                'last_page' => $this->lastPage(),
            ],
        ];
    }
}
