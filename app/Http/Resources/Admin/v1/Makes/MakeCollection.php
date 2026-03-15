<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Makes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

final class MakeCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'success' => true,
            'message' => 'Make list retrieved successfully.',
            'data' => $this->collection,
            'links' => [
                'next' => $this->nextPageUrl(),
                'prev' => $this->previousPageUrl(),
                'has_more' => $this->hasMorePages(),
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
