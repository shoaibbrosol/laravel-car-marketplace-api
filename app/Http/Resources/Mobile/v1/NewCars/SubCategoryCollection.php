<?php

declare(strict_types=1);

namespace App\Http\Resources\Mobile\v1\NewCars;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

final class SubCategoryCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        $data = SubCategoryResource::collection($this->collection);

        return [
            'data' => $data,
            'links' => [
                'next' => $this->nextPageUrl(),
                'prev' => $this->previousPageUrl(),
            ],
            'meta' => [
                'current_page' => $this->currentPage(),
                'per_page' => $this->perPage(),
                'has_more_pages' => $this->hasMorePages(),
                'last_page' => $this->lastPage(),
                'total' => $this->total(),
            ],
        ];
    }
}
