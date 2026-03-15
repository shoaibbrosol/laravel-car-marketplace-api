<?php

declare(strict_types=1);

namespace App\Http\Resources\Mobile\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ExternalLinkResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'title' => $this->resource->title,
            'link' => $this->resource->link,
            'media_url' => $this->resource->media_url,
            'description' => $this->resource->description,
            'author' => $this->resource->author,
            'source' => $this->resource->source,
            'channel_name' => $this->resource->channel_name,
            'channel_url' => $this->resource->channel_url,
            'is_default' => (bool) $this->resource->is_default,
            'sort_order' => $this->resource->sort_order,
            'updated_at' => (string) $this->resource->updated_at,
        ];
    }
}
