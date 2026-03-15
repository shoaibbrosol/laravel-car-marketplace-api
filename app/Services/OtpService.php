<?php

namespace App\Services;

use Carbon\Carbon;

class OtpService
{
    public function createOtp($model, $otp, $expiry, $phoneNumber)
    {
        $model->otp()
            ->where('status', 1)
            ->update(['status' => 0]);

        $model->otp()->create([
            'expiry' => $expiry,
            'otp' => $otp,
            'phone_number' => $phoneNumber,
            'status' => 1
        ]);
    }

    public function sendOtp(
        $phoneNumber = null,
        $email = null,
        $user,
        $sendOnEmail = false,
        $sendOnSms = false,
        $view = 'emails.otp.otp',
        $data = null,
        $subject = 'OTP - User Registration',
        $minutes = 5
    ) {
        $otp = rand(111111, 999999);
        $expiry = Carbon::now()->addMinutes($minutes)->toDateTimeString();
        $this->createOtp($user, $otp, $expiry, $phoneNumber);

        if ($phoneNumber && $sendOnSms) {
            WhatsappService::sendWhatsappMessage($phoneNumber, 'Your OTP is: ' . $otp);
        }

        if ($email && $sendOnEmail) {
            if (!$data) {
                $data = [
                    'name' => $user->name,
                    'email' => $user->email,
                    'otp' => $otp
                ];
            }

            new GenericEmail(
                $user->email,
                $subject,
                $view,
                $data
            );
            GenericEmail::sendEmail();
        }
    }
}
