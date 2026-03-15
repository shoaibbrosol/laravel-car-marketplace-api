<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Promotions;

final readonly class CreatePromotionPayload
{
    public function __construct(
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
            'title'         => $this->title,
            'descriptions'  => $this->descriptions,
            'status'        => $this->status,
            'attachment_type'=> $this->attachment_type,
            'platform'      => $this->platform,
            'valid_till'    => $this->valid_till,
            'attachment'    => $this->attachment,
        ];
    }
}
