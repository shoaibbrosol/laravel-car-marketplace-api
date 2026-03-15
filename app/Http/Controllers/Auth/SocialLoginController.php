<?php

namespace App\Http\Controllers\Auth;

use App\Actions\General\SocialLoginAction;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Services\Admin\v1\Sanctum\DeviceTokenService;
use Illuminate\Http\Request;

final readonly class SocialLoginController 
{
    public function __construct(
        private SocialLoginAction $socialLoginAction,
        private DeviceTokenService $deviceTokenService,
    ) {}
    public function __invoke(Request $request)
    {
        try {
            $request->validate([
                'token' => 'required',
                'device_id' => 'required',
                'device_name' => 'required',
                'provider' => 'required|in:google,facebook,apple'
            ]);

            $user = $this->socialLoginAction->handle(
                $request->token,
                $request->provider
            );

            $token = $this->deviceTokenService->createOrReplaceToken(
                $user,
                $request->device_id,
                $request->device_name,
            );

            return response()->json([
                'access_token' => $token->plainTextToken ?? null,
                'token_type' => 'Bearer',
                'user' => new UserResource($user->loadMissing(['roles.permissions', 'medias'])),
                'show_otp' => false,
                'is_manual' => 1
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }   
    }
}
