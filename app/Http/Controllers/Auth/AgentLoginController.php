<?php

namespace App\Http\Controllers\Auth;

use App\Http\Resources\Admin\v1\Users\UserResource;
use App\Models\Dealer;
use App\Models\User;
use App\Services\Admin\v1\Sanctum\DeviceTokenService;

final readonly class AgentLoginController 
{
    public function __construct(
        private DeviceTokenService $deviceTokenService,
    ) {}
    
    public function __invoke()
    {
        $dealer = Dealer::where('dealer_id', auth()->user()->id)->first();
        
        if (!$dealer) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Request'
            ], 400);
        }

        auth()->user()->currentAccessToken()->delete();

        $agent = User::where('id', $dealer->sale_agent_id)->first();
        $token = $this->deviceTokenService->createOrReplaceToken(
            $agent,
            '',
        );

        return response()->json([
            'access_token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($agent->loadMissing(['roles.permissions', 'medias'])),
            'show_otp' => false,
            'is_manual' => 0
        ]);
    }
}
