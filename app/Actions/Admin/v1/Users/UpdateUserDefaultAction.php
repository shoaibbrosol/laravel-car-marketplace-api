<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Users;

use App\Models\User;

class UpdateUserDefaultAction
{
    public function execute(User $user, bool $isDefault): bool
    {
        return $user->update(['is_default' => $isDefault]);
    }
}
