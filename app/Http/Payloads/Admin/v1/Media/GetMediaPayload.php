<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Media;

final readonly class GetMediaPayload
{
    /**
     * @param array<int>|null $media_ids media IDs from the media table
     */
    public function __construct(
        public string $model,
        public ?array $ids = [],
        
    ) {}

    /**
     * Convert the payload to an array for Sort.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'model' => $this->model,
            'ids' => $this->ids
        ];
    }

}