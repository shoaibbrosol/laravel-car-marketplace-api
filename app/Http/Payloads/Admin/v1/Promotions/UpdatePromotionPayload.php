<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Promotions;

final readonly class UpdatePromotionPayload
{
    public function __construct(
        public int $id,
        public string $title,
        public ?string $descriptions = null,
        public int $status = 0,
        public string $valid_till,
        public ?string $platform = null,
        public ?string $attachment_type = null,
        public ?string $attachment = null
    ) {}

    public function toArray(): array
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
        ];
    }
}
