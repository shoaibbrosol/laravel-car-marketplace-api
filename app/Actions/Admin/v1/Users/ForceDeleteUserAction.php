<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Users;

use App\Http\Payloads\Admin\v1\Users\DeleteUserPayload;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class ForceDeleteUserAction
{
    /**
     * @return array<int>|null IDs of users that were force deleted
     */
    public function handle(DeleteUserPayload $payload): ?array
    {
        $deleted = collect();

        foreach ((array) $payload->user_id as $id) {
            $user = User::withTrashed()->find($id);

            if (!$user) {
                continue;
            }

            DB::transaction(function () use ($user, &$deleted, $id) {
                // Cascade force delete soft-deletable relations first if declared
                $relations = method_exists($user, 'getAutoDeleteRelations')
                    ? $user->getAutoDeleteRelations()
                    : [];

                foreach ($relations as $relation) {
                    if (method_exists($user, $relation)) {
                        $relatedQuery = $user->{$relation}()->withTrashed();
                        $relatedQuery->get()->each(function ($relModel) {
                            if (method_exists($relModel, 'forceDelete')) {
                                $relModel->forceDelete();
                            }
                        });
                    }
                }

                // Finally force delete the User itself
                $user->forceDelete();
                $deleted->push($id);

                activity()
                    ->performedOn($user)
                    ->causedBy(auth()->user())
                    ->useLog('user_force_deleted')
                    ->withProperties(['method' => 'user_force_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has permanently deleted the user ' . $user->name);

            });
        }

        if ($deleted->isEmpty()) {
            return null;
        }

        return $deleted->all();
    }
}
