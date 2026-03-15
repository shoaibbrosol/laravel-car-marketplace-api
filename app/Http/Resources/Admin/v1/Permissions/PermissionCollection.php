<?php 
declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Permissions;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PermissionCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'success' => true,
            'message' => 'Permission list retrieved successfully.',
            'data' => $this->collection,
            'links' => [
                'next' => $this->nextPageUrl(),
                'prev' => $this->previousPageUrl(),
                'has_more' => $this->hasMorePages(),
            ],
            'meta' => [
                'total' => $this->total(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'last_page'    => $this->lastPage(),
                'total' => $this->total(),
            ],
        ];
    }
}
