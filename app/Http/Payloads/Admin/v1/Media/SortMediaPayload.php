<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Media;

final readonly class SortMediaPayload
{
    /**
     * @param array<int>|null $media_ids media IDs from the media table
     */
    public function __construct(
        public array $media_ids = [],
        
    ) {}

    /**
     * Convert the payload to an array for Sort.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'media_ids' => $this->media_ids
        ];
    }

}