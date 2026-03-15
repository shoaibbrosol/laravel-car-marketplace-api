<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Users;

use App\Http\Controllers\Controller;
use App\Http\Resources\Client\v1\Users\UserResource;

final class UserShowController extends Controller
{
    
    /**
     * Handle the incoming request to show a user.
     */
    public function __invoke(): UserResource
    {
        $user = auth()->user();
        $user->load(['roles', 'permissions', 'medias', 'country', 'province', 'city']); // eager load roles and permissions
        return new UserResource($user);
    }

}
