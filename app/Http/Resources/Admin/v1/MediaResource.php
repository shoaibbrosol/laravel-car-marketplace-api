<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'type' => 'media',
            'attributes' => [
                'name' => $this->name,
                'path' => $this->path,
                'type' => $this->type,
                'display_name' => $this->display_name,
                'description' => $this->description,
                'slug' => $this->slug,
                'icon' => $this->icon,
                'is_active' => $this->is_active,
                'is_default' => $this->is_default,
                'sort_order' => $this->sort_order,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ],
            'links' => [
                'self' => route('admin-v1:media:show', $this->id),
            ],
        ];
    }
}
