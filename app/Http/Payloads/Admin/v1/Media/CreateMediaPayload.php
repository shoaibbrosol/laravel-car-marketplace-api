<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Media;

final readonly class CreateMediaPayload
{
    /**
     * @param string|null $id
     * @param string $model 
     * @param array<int>|null $files
     * @param ?array<int>|null $media_ids
     */
    public function __construct(
        public string $id,
        public string $model,
        public array $files = [],
        public ?array $media_ids = [],
        
    ) {}

    /**
     * Convert the payload to an array for Role creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id'        => $this->id,
            'model'       => $this->model,
            'files'       => $this->files,
            'media_ids'   => $this->media_ids
        ];
    }

}