<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\Users;

use App\Models\User;
use App\Services\Admin\v1\FcmDeviceTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class DeleteUserAction
{
     public function __construct(
        private FcmDeviceTokenService $fcmService,
    ) {}
    public function handle($request): void
    {
        DB::transaction(function () use ($request) {
            $user = Auth::user();

            if (! $user) {
                abort(401, 'Unauthenticated.');
            }

            $user = Auth::user();
        if(!empty($user)){
            // Handle device token deactivation/removal
            $this->fcmService->handleLogout(
                $user,
                $request->input('device_id')
            );
        }
        $request->user()->currentAccessToken()->delete();

            // Delete user
            $user->delete();
        });
    }
}
