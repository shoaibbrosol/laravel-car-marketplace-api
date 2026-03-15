<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Users;

final readonly class DeleteUserPayload
{
    /**
     * @param array<int>|null $user_id User IDs from the users table
     */
    public function __construct(
        public ?array $user_id = null,
    ) {}

    /**
     * Convert the payload to array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->user_id,
        ];
    }
}
