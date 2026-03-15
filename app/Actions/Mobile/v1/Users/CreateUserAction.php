<?php

declare(strict_types=1);

namespace App\Actions\Mobile\v1\Users;

use App\Models\User;
use App\Http\Payloads\Mobile\v1\Users\CreateUserPayload;
use App\Services\Admin\v1\FcmDeviceTokenService;
use App\Services\OtpService;
use Spatie\Permission\Models\Role;


final readonly class CreateUserAction
{
    public function __construct(
        private FcmDeviceTokenService $fcmService,
        private OtpService $otp
    ) {}
    public function handle(CreateUserPayload $payload): User
    {
        $data = $payload->toArray();
        $data['is_mannual'] = 1;
        $user = User::create(
            attributes: $data,
        );

        // Assign multiple roles if provided
        if (!empty($payload->roles) && is_array($payload->roles)) {
            $roles = Role::whereIn('id', $payload->roles)->pluck('name')->toArray();
            if (!empty($roles)) {
                $user->assignRole($roles);
            }
        }

        $this->otp->sendOtp(
            phoneNumber: $user->phone_number,
            email: $user->email,
            user: $user,
            sendOnEmail: false,
            sendOnSms: true,
        );

        // Handle device token for push notifications
        $this->fcmService->handleRegister(
            $user,
            $payload->device_token,
            $payload->platform,
            $payload->device_id
        );
        return $user;
    }
}
