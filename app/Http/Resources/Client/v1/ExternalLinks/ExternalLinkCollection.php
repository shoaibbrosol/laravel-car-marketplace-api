<?php

declare(strict_types=1);

namespace App\Http\Resources\Client\v1\ExternalLinks;

use App\Http\Resources\Client\v1\ExternalLinkResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

final class ExternalLinkCollection extends ResourceCollection
{
    public $collects = ExternalLinkResource::class;

    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
            'meta' => [
                'current_page' => $this->currentPage(),
                'per_page' => $this->perPage(),
                'total' => $this->total(),
            ],
        ];
    }
}
