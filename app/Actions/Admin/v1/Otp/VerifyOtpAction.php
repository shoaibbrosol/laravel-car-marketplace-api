<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Otp;

use App\Enums\Admin\v1\OtpEnums;
use App\Enums\Admin\v1\UserStatus;
use App\Http\Payloads\Otp\VerifyOtpPayload;
use App\Models\Otp;
use App\Models\PasswordResetToken;
use Carbon\Carbon;

final readonly class VerifyOtpAction
{
    public function handle(VerifyOtpPayload $payload): array
    {
        $otpModel = OtpEnums::OtpEnumsModels[$payload->type];
        $otp = Otp::where([
            'objectable_id' => $payload->id,
            'objectable_type' => $otpModel['model'],
            'otp' => $payload->otp,
            'status' => 1
        ])->first();

        $otpModel['model']::where('id', $payload->id)->update(['is_active' => 1]);
        if (!$otp) {
            return [
                'success' => false,
                'message' => 'Otp is invalid'
            ];
        }

        $expiry = Carbon::parse($otp->expiry);
        if ($expiry->lte(Carbon::now())) {
            return [
                'success' => false,
                'message' => 'Otp expired, Please request for new OTP'
            ];
        }

        $otp->status = 0;
        $otp->save();

        // update user is_verified field to true

        $data = $otpModel['model']::where('id', $payload->id)->first();
        $token = null;
        if ($payload->type == 'user') {

            if (($data->is_mannual == 0 && $data->status == UserStatus::REGISTERED->value) || $payload->is_forgot_password) {
                $token = $data->email . '_' . Carbon::now()->timestamp;
                $token = md5($token);
                PasswordResetToken::create([
                    'status' => true,
                    'token' => bcrypt($token),
                    'token_lookup' => hash('sha256', $token),
                    'user_id' => $data->id
                ]);
            } else if ($data->status == UserStatus::VERIFIED->value && !empty($payload->signup_type)) {
                $data->signup_type = 'both';
            } else if ($data->status == UserStatus::REGISTERED->value && !empty($payload->signup_type)) {
                $data->signup_type = $payload->signup_type;
            }

            $data->status = UserStatus::VERIFIED->value;
            $data->is_active = 1;
            $data->email_verified_at = Carbon::now();
            $data->save();
        }


        return [
            'success' => true,
            'message' => 'Otp is verified',
            'data' => $data,
            'token' => $token
        ];
    }
}
