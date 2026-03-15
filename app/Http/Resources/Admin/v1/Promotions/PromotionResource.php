<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin\v1\Promotions;

use Illuminate\Http\Resources\Json\JsonResource;

class PromotionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'descriptions' => $this->descriptions,
            'status' => $this->status,
            'valid_till' => $this->valid_till,
            'platform' => $this->platform,
            'attachment_type' => $this->attachment_type,
            'attachment' => $this->attachment,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
