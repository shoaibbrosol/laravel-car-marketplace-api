<?php

declare(strict_types=1);
namespace App\Http\Controllers\Mobile\v1\Auth;

use Illuminate\Validation\ValidationException;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Http\Requests\Mobile\v1\Users\LoginRequest;
use App\Actions\Mobile\v1\Users\LoginUserAction;

final readonly class LoginController
{
     public function __construct(
        private LoginUserAction $loginUser,
    ) {}

    public function __invoke(LoginRequest $request)
    {
        try {
            $response = $this->loginUser->handle(
                payload: $request->payload(),
            );

            return response()->json([
                'access_token' => $response['token']->plainTextToken,
                'token_type' => 'Bearer',
                'user' => new UserResource($response['user']->loadMissing(['roles'])),
            ]);
        }
        catch (ValidationException $e) {
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        }
    }
}
