<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\ExternalLinks;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ExternalLinkResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->id,
            'type' => 'ExternalLinks',
            'attributes' => [
                'title' => $this->resource->title,
                'link' => $this->resource->link,
                'description' => $this->resource->description,
                'author' => $this->resource->author,
                'source' => $this->resource->source,
                'channel_name' => $this->resource->channel_name,
                'channel_url' => $this->resource->channel_url,
                'media_url' => $this->resource->media_url,
                'is_active' => $this->resource->is_active,
                'is_default' => $this->resource->is_default,
                'sort_order' => $this->resource->sort_order,
                'created_at' => $this->resource->created_at,
                'updated_at' => $this->resource->updated_at,
                'deleted_at' => $this->resource->deleted_at,
            ],
            'links' => [
                'self' => route('admin-v1:external-links:show', $this->resource),
            ],
        ];
    }
}
