<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Permissions;

final readonly class RestorePermissionPayload
{
    /**
     * @param array<int>|null $Permissions Permission IDs from the roles table
     */
    public function __construct(
        public ?array $permission_id = null
    ) {}

    /**
     * Convert the payload to an array for Permission creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'permission_id' => $this->permission_id,
        ];
    }

}