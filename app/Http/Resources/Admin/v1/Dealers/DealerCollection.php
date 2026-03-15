<?php 

namespace App\Http\Resources\Admin\v1\Dealers;

use App\Http\Resources\Admin\v1\Users\DealerResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DealerCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'success' => true,
            'message' => 'Dealer list retrieved successfully.',
            'data' => DealerResource::collection($this->collection),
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
