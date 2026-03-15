<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\v1\Users\UserResource;

final class UserShowController extends Controller
{
    /**
     * Handle the incoming request to show a user.
     */
    public function __invoke(Request $request, User $user): UserResource
    {
        $user->load(['roles', 'permissions', 'medias', 'dealers']); // eager load roles and permissions
        return new UserResource($user);
    }
}