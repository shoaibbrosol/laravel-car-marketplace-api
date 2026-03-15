<?php

declare(strict_types=1);

namespace App\Http\Resources\Mobile\v1\NewCars;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** @mixin \App\Models\Make */
final class MakeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $media = $this->whenLoaded('media');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'icon' => ($media->path ?? $this->icon) ?: Storage::disk('s3')->url('/make/dummy.png'),
            'sort_order' => $this->sort_order,
            'is_default' => $this->is_default,
        ];
    }
}
