<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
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
        $user = User::where('id', $request->user()->id)->update(['remember_token' => null]);
        $user = Auth::user();
        if(!empty($user)){
            // Handle device token deactivation/removal
            $this->fcmService->handleLogout(
                $user,
                $request->input('device_id')
            );
        }
        $request->user()->currentAccessToken()->delete();

        //also add event dispatch here for marketing
       // \App\Events\Marketing\LogoutCompleted::dispatch($user);

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
