<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use Illuminate\Validation\ValidationException;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Http\Requests\Admin\v1\Users\LoginRequest;
use App\Actions\Admin\v1\Users\LoginUserAction;
use App\Services\OtpService;
use Illuminate\Support\Facades\Log;


use function Illuminate\Support\minutes;

final readonly class LoginController
{
    public function __construct(
        private LoginUserAction $loginUser,
        private OtpService $otp
    ) {}

    public function __invoke(LoginRequest $request)
    {
        try {
            $response = $this->loginUser->handle(
                payload: $request->payload(),
            );

            $payload = $request->payload();

            if ($response['is_manual'] == 0 || $response['show_otp']) {
                $this->otp->sendOtp(
                    phoneNumber: $response['user']->phone_number,
                    email: $response['user']->email,
                    user: $response['user'],
                    sendOnEmail: $payload->signup_type == 'email' ? true : false,
                    sendOnSms: $payload->signup_type == 'phone_number' ? true : false,
                    subject: 'Account Verification - OTP',
                    minutes: 1440
                );
            }

            try {
                  //add event login started for marketing
                \App\Events\Marketing\LoginStarted::dispatch(request()->url(), 'login_started');
            } catch (\Exception $e) {
                // Log the error but don't fail the login process
                Log::error("Failed to dispatch LoginStarted event: " . $e->getMessage());
            }

            activity()
                ->performedOn($response['user'])
                ->causedBy($response['user'])
                ->useLog('user-activity')
                ->withProperties(['method' => 'login', 'status' => 'success'])
                ->log($response['user']->name . ' logged in at ');

            try {
                //also add event dispatch here for marketing for login completed
                \App\Events\Marketing\LoginCompleted::dispatch(
                    $response['user']->name,
                    $response['user']->email ?? $response['user']->phone_number,
                    $response['user']->id,
                    'login_success'
                );
            } catch (\Exception $e) {
                // Log the error but don't fail the login process
                Log::error("Failed to dispatch LoginCompleted event: " . $e->getMessage());
            }

            return response()->json([
                'access_token' => $response['token'] ? $response['token']->plainTextToken : null,
                'token_type' => 'Bearer',
                'user' => new UserResource($response['user']->loadMissing(['roles.permissions', 'medias'])),
                'show_otp' => $response['show_otp'],
                'is_manual' => $response['is_manual']
            ]);
        } catch (ValidationException $e) {
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        }
    }
}
