<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Users;

use App\Models\User;
use App\Http\Payloads\Admin\v1\Users\LoginUserPayload;
use Illuminate\Support\Facades\Hash;
use App\Services\Admin\v1\Sanctum\DeviceTokenService;
use Illuminate\Validation\ValidationException;
use App\Enums\Admin\v1\UserStatus;

final readonly class LoginUserAction
{
    public function __construct(
        private DeviceTokenService $deviceTokenService,
    ) {}

    public function handle(LoginUserPayload $payload): array
    {
        $user = User::when($payload->signup_type == 'email', function ($q) use ($payload) {
            $q->whereRaw('LOWER(email) = ?', [strtolower($payload->email)]);
        })
            ->when($payload->signup_type == 'phone_number', function ($q) use ($payload) {

                // 1️⃣ Remove everything except digits
                $phone = preg_replace('/[^0-9]/', '', $payload->phone_number);

                // 2️⃣ Normalize Pakistan numbers
                if (str_starts_with($phone, '0')) {
                    $phone = '92' . substr($phone, 1);
                }

                // 3️⃣ Compare after removing '+' from database values
                $q->whereRaw("REPLACE(phone_number, '+', '') = ?", [$phone]);
            })
            ->first();

        $otp = false;
        $status = true;
        // Check if user exists and password is correct
        if (!$user) {
            throw ValidationException::withMessages([
                'failed' => ['The user does not exist or removed by admin.'],
            ]);
        } else if ($user->status === UserStatus::REGISTERED->value) {
            // throw ValidationException::withMessages([
            //     'failed' => ['The User is not registered. Please verify your email.'],
            // ]);
            return [
                'user' => $user,
                'token' => null,
                'status' => false,
                'show_otp' => true,
                'is_manual' => $user->is_mannual
            ];
        } else if ($user->signup_type != $payload->signup_type && $user->signup_type != 'both') {
            // throw ValidationException::withMessages([
            //     'failed' => ['The ' . str_replace('_', ' ', $payload->signup_type) . ' is not verified.'],
            // ]);

            return [
                'user' => $user,
                'token' => null,
                'status' => false,
                'show_otp' => true,
                'is_manual' => 1
            ];
        } else if (!Hash::check($payload->password, $user->password)) {
            throw ValidationException::withMessages([
                'failed' => ['The provided credentials are incorrect.'],
            ]);
        } else if ($user->status === UserStatus::BLOCKED->value) {
            throw ValidationException::withMessages([
                'failed' => ['The User is blocked. Please contact the administrator.'],
            ]);
        } else if ($user->status === UserStatus::SUSPENDED->value) {
            throw ValidationException::withMessages([
                'failed' => ['The User is suspended. Please contact the administrator.'],
            ]);
        } else if ($user->status === UserStatus::PENDING->value) {
            throw ValidationException::withMessages([
                'failed' => ['The User is pending. Please verify your email.'],
            ]);
        } else if ($user->is_active === null || $user->is_active === false) {
            throw ValidationException::withMessages([
                'failed' => ['The User is inactive. Please contact the administrator.'],
            ]);
        }

        // Check if user is active
        if ($user->is_active == 0) {
            throw ValidationException::withMessages([
                'email' => ['Your account is inactive. Please contact the administrator.'],
            ]);
        }

        $token = $this->deviceTokenService->createOrReplaceToken(
            $user,
            $payload->device_id,
            $payload->device_name,
            $payload->remember_me
        );

        if ($payload->remember_me) {
            $user->remember_token = $token->plainTextToken;
            $user->save();
        }

        return [
            'user' => $user,
            'token' => $status ? $token : null,
            'status' => $status,
            'show_otp' => $otp,
            'is_manual' => 1
        ];
    }
}
