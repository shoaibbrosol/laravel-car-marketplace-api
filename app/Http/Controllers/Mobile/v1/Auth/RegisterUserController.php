<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Auth;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Mobile\v1\Users\StoreRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Actions\Mobile\v1\Users\CreateUserAction;
use App\Http\Resources\Admin\v1\Users\UserResource;

final readonly class RegisterUserController
{
    public function __construct(
        private CreateUserAction $createUser,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        try {
            $user = $this->createUser->handle(
                payload: $request->payload(),
            );
            if (! $user) {
                return new MessageResponse(
                    message: __('user.v1.create.failure'),
                    status: Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }
            $token = $user->createToken('mobile')->plainTextToken;

            return response()->json([
                'message' => __('user.v1.create.success'),
                'access_token' => $token,
                'token_type' => 'Bearer',
                'data' => new UserResource($user->loadMissing(['roles'])),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
