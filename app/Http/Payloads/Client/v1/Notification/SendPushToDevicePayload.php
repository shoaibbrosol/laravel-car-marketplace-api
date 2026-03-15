<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Notification;

final readonly class SendPushToDevicePayload
{
    /**
     * @param int $user_id
     * @param string $title
     * @param string $body
     * @param array<string, mixed> $data
     * @param string|null $platform
     * @param bool $is_silent
     * @param int $notifiable_id
     * @param string $notifiable_type
     */
    public function __construct(
        public int $user_id,
        public string $title,
        public string $body,
        public int $notifiable_id,
        public string $notifiable_type,
        public array $data = [],
        public ?string $platform = null,
        public bool $is_silent = false,
    ) {}

    /**
     * Convert the payload to an array for further usage.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'user_id'         => $this->user_id,
            'title'           => $this->title,
            'body'            => $this->body,
            'notifiable_id'   => $this->notifiable_id,
            'notifiable_type' => $this->notifiable_type,
            'data'            => $this->data,
            'platform'        => $this->platform,
            'is_silent'       => $this->is_silent,
        ];
    }
}
