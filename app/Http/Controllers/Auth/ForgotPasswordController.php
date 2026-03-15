<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Resources\Auth\MessageResource;
use App\Models\User;
use App\Enums\Admin\v1\UserStatus;
use App\Models\PasswordResetToken;
use App\Services\GenericEmail;
use App\Services\OtpService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    public function __construct(private OtpService $otp) {}
    public function __invoke(ForgotPasswordRequest $request)
    {
        $user = User::when($request->signup_type == 'email', function ($q) use ($request) {
                return $q->where('email', $request->email);
            })
            ->when($request->signup_type == 'phone_number', function ($q) use ($request) {
                return $q->where('phone_number', $request->phone_number);
            })
            ->where('deleted_at', null)
            ->first();

        if (!$user) {
            return response()->json([
                'data' => [
                    'user_id' => '',
                    'reset_url' => '', // Include the reset URL in the response
                    'status'    => 'failed',
                    'message' =>  'Account not found.',
                    'showOtp' => false
                ]
            ]);
        }

        if ($user->trashed()) {
            return response()->json([
                'data' => [
                    'user_id' => '',
                    'reset_url' => '', // Include the reset URL in the response
                    'status'    => 'failed',
                    'message' =>  'This account has been deactivated.',
                    'showOtp' => false
                ]
            ]);
        }

        if (in_array($user->status, [
            UserStatus::PENDING->value,
            UserStatus::BLOCKED->value,
            UserStatus::SUSPENDED->value,
            UserStatus::REGISTERED->value
        ])) {
            return response()->json([
                'data' => [
                    'user_id' => $user->id,
                    'reset_url' => '', // Include the reset URL in the response
                    'status'    => 'failed',
                    'message' =>  'This account is not verified.',
                    'showOtp' => true
                ]
            ]);
        }

        // Step 1: Generate reset token manually
        $token = $user->email . '_' . Carbon::now()->timestamp;
        $token = md5($token);
        PasswordResetToken::create([
            'status' => true,
            'token' => bcrypt($token),
            'token_lookup' => hash('sha256', $token),
            'user_id' => $user->id
        ]);


        // Step 2: Build the reset link (frontend or backend URL)
        $resetUrl = config('app.frontend_url')
            ? config('app.frontend_url') . '/reset-password?token=' . $token . '&email=' . urlencode($user->email)
            : url('/reset-password?token=' . $token . '&email=' . urlencode($user->email));

        // $status = Password::sendResetLink($request->only('email'));

        $this->otp->sendOtp(
            phoneNumber: $request->signup_type !== 'phone_number' ? null : $user->phone_number,
            email: $request->signup_type == 'email' ? $user->email : null,
            user: $user,
            sendOnEmail: $request->signup_type == 'email' ? true : false,
            sendOnSms: $request->signup_type == 'email' ? false : true,
            subject: 'Forget Password OTP',
            minutes: 1440
        );

        Log::info('Password reset status', ['status' => 'success', 'email' => $request->email]);
        return response()->json([
            'data' => [
                'user_id' => $user->id,
                'reset_url' => $resetUrl, // Include the reset URL in the response
                'status'    => 'success',
                'message' =>  'Check your email for the reset link.'
            ]
        ]);
    }
}
