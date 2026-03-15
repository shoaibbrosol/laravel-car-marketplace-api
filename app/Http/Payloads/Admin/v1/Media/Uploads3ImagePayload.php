<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Media;

final readonly class Uploads3ImagePayload
{
    /**
    * @param string|null $id
    * @param string $model 
    */
    public function __construct(
        public string $id,
        public string $model,
    ) {}

    /**
     * Convert the payload to an array for Sort.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'model' => $this->model
        ];
    }

}