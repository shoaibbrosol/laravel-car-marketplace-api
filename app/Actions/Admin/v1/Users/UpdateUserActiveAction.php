<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Users;

use App\Models\User;

class UpdateUserActiveAction
{
    public function execute(User $user, bool $isActive): bool
    {
        $updated = $user->update(['is_active' => $isActive]);

        if ($updated) {
            
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->useLog('user_updated')
                ->withProperties(['method' => $isActive ? 'user_activated' : 'user_deactivated', 'status' => 'success'])
                ->log(auth()->user()->name . ' has ' . ($isActive ? 'activated' : 'deactivated') . ' the user "' . $user->name . '".');
        }
        return $updated;
    }
}
