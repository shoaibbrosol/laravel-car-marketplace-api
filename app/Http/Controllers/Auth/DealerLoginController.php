<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\DealerLoginRequest;
use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Models\Dealer;
use App\Models\User;
use App\Services\Admin\v1\Sanctum\DeviceTokenService;

final readonly class DealerLoginController
{
    public function __construct(
        private DeviceTokenService $deviceTokenService,
    ) {}
    
    public function __invoke(DealerLoginRequest $request)
    {
        $payload = $request->payload();
        $checkValid = Dealer::where([
            'sale_agent_id' => auth()->user()->id,
            'dealer_id' => $payload->dealer_id
        ])->exists();

        if (!$checkValid) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Request'
            ], 400);
        }

        auth()->user()->currentAccessToken()->delete();

        $dealer = User::where('id', $payload->dealer_id)->first();
        $token = $this->deviceTokenService->createOrReplaceToken(
            $dealer,
            $payload->device_id,
        );

        return response()->json([
            'access_token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($dealer->loadMissing(['roles.permissions', 'medias'])),
            'show_otp' => false,
            'is_manual' => 0
        ]);
    }
}
