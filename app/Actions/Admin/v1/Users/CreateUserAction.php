<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Users;

use App\Enums\Admin\v1\UserStatus;
use App\Models\User;
use App\Http\Payloads\Admin\v1\Users\CreateUserPayload;
use App\Models\Role;
use App\Services\GenericEmail;
use App\Services\OtpService;
use Carbon\Carbon;


final readonly class CreateUserAction
{
    public function __construct(private OtpService $otp) {}
    public function handle(CreateUserPayload $payload): User
    {
        $data = $payload->toArray();
        $data['is_mannual'] = 1;
        if (!empty(auth()->user() && auth()->user()->can('users.manage_menu'))) {
            $data['status'] = UserStatus::VERIFIED->value;
        }
        $user = User::create(
            attributes: $data,
        );

        $this->otp->sendOtp(
            phoneNumber: $payload->signup_type !== 'phone_number' ? null : $user->phone_number,
            email: $payload->signup_type == 'email' ? $user->email : null,
            user: $user,
            sendOnEmail: $payload->signup_type == 'email' ? true : false,
            sendOnSms: $payload->signup_type == 'email' ? false : true,
            minutes: 1440
        );

        // Assign multiple roles if provided
        if (!empty($payload->roles) && is_array($payload->roles)) {
            $roles = Role::whereIn('id', $payload->roles)->pluck('name')->toArray();
            if (!empty($roles)) {
                $user->assignRole($roles);
            }
        }
        return $user;
    }
}
