<?php

namespace App\Observers\Admin\v1;

use App\Models\User;
use App\Helpers\UserActivityTracker;
use App\Helpers\SoftDeleteHelper;

class UserObserver
{
    public function creating(User $user): void
    {
        // Before a user is created
        //logger('Creating User: ' . $user->email);
        logger('Creating User');
    }

    public function created(User $user): void
    {
        logger('User Created');

        /* $actorId = UserActivityTracker::getUserId();

        if ($actorId) {
            $actor = User::find($actorId);
            $name = $actor->name ?? 'Unknown';
            $email = $user->email;
            $timestamp = now()->format('d-m-Y H:i:s');
        }

        logger("{$name} has created the user “{$email}” at {$timestamp}"); */
    }

    public function updating(User $user): void
    {
        logger('Updating Data User ID: ' . $user->id);
    }

    public function updated(User $user): void
    {
        //$actorId = UserActivityTracker::getUserId();

        // If there's no actor (e.g., password reset via public route)
        /* if (! $actorId) {
            logger('User Updated: ' . $user->email);
            return;
        }

        $actor = User::find($actorId);
        $name = $actor->name ?? 'Unknown';
        $email = $user->email;
        $timestamp = now()->format('d-m-Y H:i:s');

        logger("{$name} has updated the user “{$email}” at {$timestamp}");  */
    }

    public function deleting(User $user): void
    {
        logger('Deleting User: ' . $user->email);
    }

    public function deleted(User $user): void
    {
        logger('User Deleted: ' . $user->email);

        $relations = $user->getAutoDeleteRelations();
        SoftDeleteHelper::cascadeSoftDelete($user, $relations);

       /* $actorId = UserActivityTracker::getUserId();

        // If there's no actor (e.g., password reset via public route)
        if (! $actorId) {
            logger('User Deleted: ' . $user->email);
            return;
        }

        $actor = User::find($actorId);
        $name = $actor->name ?? 'Unknown';
        $email = $user->email;
        $timestamp = now()->format('d-m-Y H:i:s');

        logger("{$name} has Deleted the user “{$email}” at {$timestamp}");  */
    }

    public function restored(User $user): void
    {
        logger('User Restored: ' . $user->email);
    }

    public function forceDeleted(User $user): void
    {
        logger('User Force Deleted: ' . $user->email);
    }
}
