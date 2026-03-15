<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Otp;

use App\Enums\Admin\v1\OtpEnums;
use App\Http\Payloads\Otp\ResendOtpPayload;
use App\Models\Otp;
use App\Services\GenericEmail;
use App\Services\OtpService;
use Carbon\Carbon;

final readonly class ResendOtpAction
{
    public function __construct(private OtpService $otp) {}
    public function handle(ResendOtpPayload $payload): array
    {
        $otpModel = OtpEnums::OtpEnumsModels[$payload->type];
        Otp::where([
            'objectable_type' => $otpModel['model'],
            'objectable_id' => $payload->id,
        ])->update(['status' => 0]);
        $model = $otpModel['model']::where('id', $payload->id)->first();

        $signup_type = 'phone_number';
        if ($payload->type == 'user') {
            $signup_type = $model->signup_type;
        }

        $this->otp->sendOtp(
            $model->phone_number, 
            $model->email, 
            $model, 
            $signup_type == 'email' || $signup_type == 'both' ? true : false, 
            $signup_type == 'phone_number' || $signup_type == 'both' ? true : false,
            subject: 'OTP - Request'
        );

        return [
            'success' => true,
            'message' => 'Otp is sent to your email',
        ];
    }
}
