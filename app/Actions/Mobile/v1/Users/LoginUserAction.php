<?php

declare(strict_types=1);

namespace App\Actions\Mobile\v1\Users;

use App\Models\User;
use App\Http\Payloads\Mobile\v1\Users\LoginUserPayload;
use Illuminate\Support\Facades\Hash;
use App\Services\Admin\v1\Sanctum\DeviceTokenService;
use Illuminate\Validation\ValidationException;
use App\Enums\Admin\v1\UserStatus;
use App\Services\Admin\v1\FcmDeviceTokenService;

final readonly class LoginUserAction
{
    public function __construct(
        private DeviceTokenService $deviceTokenService,
        private FcmDeviceTokenService $fcmService,
    ) {}

    public function handle(LoginUserPayload $payload): array
    {
        // Determine login field: email or phone number
        $query = User::query();

        if (!empty($payload->email)) {
            $query->whereRaw('LOWER(email) = ?', [strtolower($payload->email)]);
        } elseif (!empty($payload->phone_number)) {
            $query->where('phone_number', $payload->phone_number);
        } else {
            throw ValidationException::withMessages([
                'failed' => ['Either email or phone number is required for login.'],
            ]);
        }

        $user = $query->first();

        // === Validation chain ===

        // 1️⃣ User existence
        if (!$user) {
            throw ValidationException::withMessages([
                'failed' => ['The user does not exist or was removed by admin.'],
            ]);
        }

        // 2️⃣ Password
        if (!Hash::check($payload->password, $user->password)) {
            throw ValidationException::withMessages([
                'failed' => ['The provided credentials are incorrect.'],
            ]);
        }

        // 3️⃣ Status checks
        if ($user->status === UserStatus::PENDING->value) {
            throw ValidationException::withMessages([
                'failed' => ['The user is pending. Please verify your email.'],
            ]);
        }

        if ($user->status === UserStatus::BLOCKED->value) {
            throw ValidationException::withMessages([
                'failed' => ['The user is blocked. Please contact the administrator.'],
            ]);
        }

        if ($user->status === UserStatus::SUSPENDED->value) {
            throw ValidationException::withMessages([
                'failed' => ['The user is suspended. Please contact the administrator.'],
            ]);
        }

        if ($user->status !== UserStatus::REGISTERED->value) {
            throw ValidationException::withMessages([
                'failed' => ['The user is not registered. Please verify your account.'],
            ]);
        }

        // 4️⃣ Active check — fixed comparison (was assignment!)
        if ($user->is_active === false || $user->is_active === 0 || $user->is_active === null) {
            throw ValidationException::withMessages([
                'failed' => ['Your account is inactive. Please contact the administrator.'],
            ]);
        }

        // === Issue new token ===
        $token = $this->deviceTokenService->createOrReplaceToken(
            $user,
            $payload->device_id,
            $payload->device_name
        );


        
        // Handle device token registration for push notifications
        $this->fcmService->handleLogin(
            $user,
            $payload->device_token,
            $payload->platform,
            $payload->device_id
        );

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
