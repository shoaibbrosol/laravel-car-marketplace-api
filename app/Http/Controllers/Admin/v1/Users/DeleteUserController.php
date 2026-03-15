<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\v1\Users\DeleteUserRequest;
use App\Http\Resources\Admin\v1\Users\UserResource;

final class DeleteUserController extends Controller
{
    public function __invoke(DeleteUserRequest $request) : JsonResponse
    {
        $userIds = (array) $request->user_id;

        $deletedUsers = DB::transaction(function () use ($userIds) {

            $users = User::whereIn('id', $userIds)->get();

            foreach ($users as $user) {
                $user->delete(); // Observer handles related models

                activity()
                    ->performedOn($user)
                    ->causedBy(auth()->user())
                    ->useLog('user_deleted')
                    ->withProperties(['method' => 'user_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has deleted the user ' . $user->name);
                    
            }
        });

        // Now fetch soft-deleted users to include deleted_at
        $deletedUsers = User::withTrashed()
            ->with(['roles', 'permissions'])
            ->whereIn('id', $userIds)
            ->get();

        return response()->json([
            'message' => 'User(s) and related models soft deleted successfully.',
            'data' => UserResource::collection($deletedUsers),
        ]);
    }
}