<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Chats;

final readonly class GetOrCreateConversationPayload
{
    public function __construct(
        public int $user_id,
        public int $type_id,
        public string $type
    ) {}

    public function toArray(): array
    {
        return [
            'user_id' => $this->user_id,
            'type_id' => $this->type_id,
            'type' => $this->type,
        ];
    }
}
