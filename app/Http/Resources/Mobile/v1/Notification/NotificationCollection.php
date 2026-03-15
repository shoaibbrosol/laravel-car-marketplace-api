<?php

namespace App\Http\Resources\Mobile\v1\Notification;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class NotificationCollection extends ResourceCollection
{
    private ?array $additionalMeta = null;

    public function withMeta(array $meta): self
    {
        $this->additionalMeta = $meta;
        return $this;
    }

    public function toArray(Request $request): array
    {
        $response = [
            'data' => NotificationResource::collection($this->collection),
        ];

        if ($this->additionalMeta) {
            $response['meta'] = $this->additionalMeta;
        }

        return $response;
    }

    public function withResponse($request, $response)
    {
        $response->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
