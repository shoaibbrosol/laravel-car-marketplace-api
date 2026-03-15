<?php 

namespace App\Http\Resources\Admin\v1\Users;

use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        // Check if the resource is paginated (from paginate()) or just a collection (from get())
        $isPaginated = method_exists($this->resource, 'currentPage');

        $response = [
            'success' => true,
            'message' => 'User list retrieved successfully.',
            'data' => $this->collection,
        ];

        if ($isPaginated) {
            $response['links'] = [
                'next' => $this->nextPageUrl(),
                'prev' => $this->previousPageUrl(),
                'has_more' => $this->hasMorePages(),
            ];
            $response['meta'] = [
                'current_page' => $this->currentPage(),
                'per_page' => $this->perPage(),
                'has_more_pages' => $this->hasMorePages(),
                'last_page' => $this->lastPage(),
                'total' => $this->total(),
            ];
        } else {
            // For non-paginated collections, provide basic metadata
            $response['links'] = [
                'next' => null,
                'prev' => null,
                'has_more' => false,
            ];
            $response['meta'] = [
                'current_page' => 1,
                'per_page' => $this->collection->count(),
                'has_more_pages' => false,
                'last_page' => 1,
                'total' => $this->collection->count(),
            ];
        }

        return $response;
    }
}
