<?php

namespace App\Http\Resources\Admin\v1\ActivityLog;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\CursorPaginator;

class ActivityLogCursorCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $paginator = $this->resource instanceof CursorPaginator ? $this->resource : null;
        
        if (!$paginator) {
            return ActivityLogCursorResource::collection($this->collection)->toArray($request);
        }
        
        return [
            'data' => ActivityLogCursorResource::collection($paginator->items()),
            'cursor' => [
                'next_cursor' => $paginator->nextCursor()?->encode(),
                'prev_cursor' => $paginator->previousCursor()?->encode(),
                'has_next_page' => $paginator->hasMorePages(),
                'has_prev_page' => $paginator->previousCursor() !== null,
                'per_page' => $paginator->perPage(),
                'count' => $paginator->count(),
            ],
            'meta' => [
                'total' => null, // Cursor pagination doesn't have total count
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        ];
    }
}