<?php

namespace App\Http\Controllers\Mobile\v1\Auth;

use App\Http\Controllers\Controller;
use App\Services\Admin\v1\FcmDeviceTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function __construct(
        private FcmDeviceTokenService $fcmService,
    ) {}
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $user = Auth::user();
        if(!empty($user)){
            // Handle device token deactivation/removal
            $this->fcmService->handleLogout(
                $user,
                $request->input('device_id')
            );
        }

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
