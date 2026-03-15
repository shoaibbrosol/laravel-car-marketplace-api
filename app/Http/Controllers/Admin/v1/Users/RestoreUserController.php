<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Helpers\RestoreHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\Users\RestoreUserRequest;
use App\Http\Resources\Admin\v1\Users\UserResource;

final readonly class RestoreUserController
{
    public function __invoke(RestoreUserRequest $request): JsonResponse
    {
        $restoredUsers = [];

        foreach ($request->user_id as $id) {
            $user = User::withTrashed()
                ->with(['roles', 'permissions'])
                ->findOrFail($id);

            DB::transaction(function () use (&$restoredUsers, $user) {
                $user->restore();
                activity()
                    ->performedOn($user)
                    ->causedBy(auth()->user())
                    ->useLog('user_restored')
                    ->withProperties(['method' => 'user_restored', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has restored the user ' . $user->name);

                $relations = $user->getAutoDeleteRelations();
                RestoreHelper::cascadeRestore($user, $relations);

                $restoredUsers[] = $user->fresh()->load(['posts', 'roles', 'permissions']); // get updated model
            });
        }
        
        return response()->json([
            'message' => 'User(s) and related models restored successfully.',
            'data' => UserResource::collection(collect($restoredUsers)),
        ]);
    }
}
