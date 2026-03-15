<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Admin\v1\Users\CheckSessionAction;
use App\Actions\Admin\v1\Users\LoginUserAction;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckSessionController
{
    public function __construct(
        private CheckSessionAction $loginUser,
    ) {}

    public function __invoke(Request $request)
    {
        try {
            $response = $this->loginUser->handle($request);
            if (Auth::check()) {
                $user = User::where('id', auth()->user()->id)
                    ->with('roles.permissions')
                    ->first();

                $response['user'] = new UserResource($user);
            }
            return response()->json($response);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
