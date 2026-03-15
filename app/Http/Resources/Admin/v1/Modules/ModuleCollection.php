<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Modules;

use Illuminate\Http\Resources\Json\ResourceCollection;

final class ModuleCollection extends ResourceCollection
{
    public $collects = ModuleResource::class;

    public function toArray($request): array
    {
        return [
            'data' => $this->collection,
            'meta' => [
                'total' => $this->total(),
                'count' => $this->count(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'total_pages' => $this->lastPage(),
            ],
        ];
    }
}
