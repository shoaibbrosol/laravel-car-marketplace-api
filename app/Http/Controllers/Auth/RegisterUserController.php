<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Admin\v1\Users\StoreRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Actions\Admin\v1\Users\CreateUserAction;
use App\Http\Resources\Admin\v1\Users\UserResource;
use Illuminate\Support\Facades\Log;

final readonly class RegisterUserController
{
    public function __construct(
        private CreateUserAction $createUser,
    ) {}

    public function __invoke(StoreRequest $request)
    {
        try {

            try{
                //add event signpup started for marketing
                \App\Events\Marketing\SignupStarted::dispatch(
                    $request->payload()->name,
                    $request->payload()->email ?? $request->payload()->phone_number ?? '',
                    'signup_started'
                );
            } catch (\Exception $e) {
                // Log the error but don't fail the signup process
                Log::error("Failed to dispatch SignupStarted event: " . $e->getMessage());
            }

            $user = $this->createUser->handle(
                payload: $request->payload(),
            );
            
            if (! $user) {
                return new MessageResponse(
                    message: __('user.v1.create.failure'),
                    status: Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }

            try {
                //add event signpup completed for marketing
                \App\Events\Marketing\SignupCompleted::dispatch(
                    $user->name,
                    $user->email ?? $user->phone_number ?? '',
                    __('user.v1.create.success'),
                    $user->id,
                    'signup_success'
                );
            } catch (\Exception $e) {
                // Log the error but don't fail the signup process
                Log::error("Failed to dispatch SignupCompleted event: " . $e->getMessage());
            }

            return response()->json([
                'message' => __('user.v1.create.success'),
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
