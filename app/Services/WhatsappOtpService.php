<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

final class WhatsappOtpService
{
    public function send(string $rawPhone): array
    {
        $phone = $this->normalizePakistaniPhone($rawPhone);
        $user = User::where('phone_number', $phone)->first();

        $existing = Otp::where('channel', 'whatsapp')
            ->where('status', 1)
            ->where('phone_number', $phone)
            ->when($user, function ($q) use ($user): void {
                $q->where('objectable_type', User::class)->where('objectable_id', $user->id);
            }, function ($q): void {
                $q->where('objectable_type', User::class)->where('objectable_id', 0);
            })
            ->latest('id')
            ->first();

        if ($existing) {
            $expiryAt = Carbon::parse($existing->expiry);
            if ($expiryAt->gt(Carbon::now())) {
                $seconds = Carbon::now()->diffInSeconds($expiryAt, false);
                return [
                    'status' => 429,
                    'body' => [
                        'success' => false,
                        'message' => 'An OTP has already been sent. Please wait before requesting a new one.',
                        'retry_after_seconds' => max(0, $seconds),
                    ],
                ];
            }
            return [
                'status' => 400,
                'body' => [
                    'success' => false,
                    'message' => 'OTP expired, please request a resend to get a new OTP',
                ],
            ];
        }

        $otpCode = $this->isTestNumber($phone)
            ? (string) config('app.whatsapp_test_otp', '111111')
            : (string) rand(111111, 999999);
        $expiry = Carbon::now()->addMinutes(2)->toDateTimeString();

        if ($this->isTestNumber($phone)) {
            if ($user) {
                $user->otp()->create([
                    'otp' => $otpCode,
                    'expiry' => $expiry,
                    'status' => 1,
                    'phone_number' => $phone,
                    'channel' => 'whatsapp',
                    'resend_count' => 0,
                ]);
            } else {
                Otp::create([
                    'objectable_type' => User::class,
                    'objectable_id' => 0,
                    'otp' => $otpCode,
                    'expiry' => $expiry,
                    'status' => 1,
                    'phone_number' => $phone,
                    'channel' => 'whatsapp',
                    'resend_count' => 0,
                ]);
            }
            return ['status' => 200, 'body' => ['success' => true, 'message' => 'OTP sent via WhatsApp']];
        }

        $send = WhatsappService::sendWhatsappMessage($phone, 'Your OTP is: ' . $otpCode);
        if (true !== $send) {
            return [
                'status' => 500,
                'body' => ['success' => false, 'message' => is_string($send) ? $send : 'Failed to send OTP'],
            ];
        }

        if ($user) {
            $user->otp()->create([
                'otp' => $otpCode,
                'expiry' => $expiry,
                'status' => 1,
                'phone_number' => $phone,
                'channel' => 'whatsapp',
                'resend_count' => 0,
            ]);
        } else {
            Otp::create([
                'objectable_type' => User::class,
                'objectable_id' => 0,
                'otp' => $otpCode,
                'expiry' => $expiry,
                'status' => 1,
                'phone_number' => $phone,
                'channel' => 'whatsapp',
                'resend_count' => 0,
            ]);
        }

        return ['status' => 200, 'body' => ['success' => true, 'message' => 'OTP sent via WhatsApp']];
    }

    public function resend(string $rawPhone): array
    {
        $phone = $this->normalizePakistaniPhone($rawPhone);
        $user = User::where('phone_number', $phone)->first();
        $otp = Otp::where('channel', 'whatsapp')
            ->where('status', 1)
            ->where('phone_number', $phone)
            ->when($user, function ($q) use ($user): void {
                $q->where('objectable_type', User::class)->where('objectable_id', $user->id);
            }, function ($q): void {
                $q->where('objectable_type', User::class)->where('objectable_id', 0);
            })
            ->latest('id')->first();

        if ( ! $otp) {
            return ['status' => 400, 'body' => ['success' => false, 'message' => 'No active OTP to resend. Please send a new OTP']];
        }

        $nextAllowedResendAt = Carbon::parse($otp->updated_at)->addMinutes(2);
        if (Carbon::now()->lt($nextAllowedResendAt)) {
            $seconds = Carbon::now()->diffInSeconds($nextAllowedResendAt, false);
            return [
                'status' => 429,
                'body' => [
                    'success' => false,
                    'message' => 'Please wait before resending a new OTP.',
                    'retry_after_seconds' => max(0, $seconds),
                ],
            ];
        }

        if ((int) $otp->resend_count >= 5) {
            return ['status' => 429, 'body' => ['success' => false, 'message' => 'Resend limit reached for this OTP']];
        }

        $newOtp = $this->isTestNumber($phone)
            ? (string) config('app.whatsapp_test_otp', '111111')
            : (string) rand(111111, 999999);

        if ($this->isTestNumber($phone)) {
            $otp->otp = $newOtp;
            $otp->resend_count = (int) $otp->resend_count + 1;
            $otp->expiry = Carbon::now()->addMinutes(2)->toDateTimeString();
            $otp->save();
            return ['status' => 200, 'body' => ['success' => true, 'message' => 'OTP resent via WhatsApp', 'resend_count' => (int) $otp->resend_count]];
        }

        $send = WhatsappService::sendWhatsappMessage($phone, 'Your OTP is: ' . $newOtp);
        if (true !== $send) {
            return ['status' => 500, 'body' => ['success' => false, 'message' => is_string($send) ? $send : 'Failed to resend OTP']];
        }

        $otp->otp = $newOtp;
        $otp->resend_count = (int) $otp->resend_count + 1;
        $otp->expiry = Carbon::now()->addMinutes(2)->toDateTimeString();
        $otp->save();

        return ['status' => 200, 'body' => ['success' => true, 'message' => 'OTP resent via WhatsApp', 'resend_count' => (int) $otp->resend_count]];
    }

    public function verify(string $rawPhone, string $otpCode): array
    {
        $phone = $this->normalizePakistaniPhone($rawPhone);
        $user = User::where('phone_number', $phone)->first();
        $otp = Otp::where('channel', 'whatsapp')
            ->where('status', 1)
            ->where('otp', $otpCode)
            ->when($user, function ($q) use ($user): void {
                $q->where('objectable_type', User::class)->where('objectable_id', $user->id);
            }, function ($q): void {
                $q->where('objectable_type', User::class)->where('objectable_id', 0);
            })
            ->latest('id')->first();

        if ( ! $otp) {
            return ['status' => 400, 'body' => ['success' => false, 'message' => 'OTP is invalid']];
        }

        if (Carbon::parse($otp->expiry)->lte(Carbon::now())) {
            return ['status' => 400, 'body' => ['success' => false, 'message' => 'OTP expired, please request a new OTP']];
        }

        $otp->status = 0;
        $otp->save();

        return ['status' => 200, 'body' => ['success' => true, 'message' => 'OTP verified']];
    }

    public function isVerified(string $rawPhone): array
    {
        $phone = $this->normalizePakistaniPhone($rawPhone);
        $user = User::where('phone_number', $phone)->first();
        if ($user && 1 === (int) ($user->is_active ?? 0)) {
            return ['status' => 200, 'body' => ['success' => true, 'verified' => true, 'source' => 'user']];
        }

        $verifiedOtp = Otp::where('channel', 'whatsapp')
            ->where('status', 0)
            ->when($user, function ($q) use ($user): void {
                $q->where('objectable_type', User::class)->where('objectable_id', $user->id);
            }, function ($q): void {
                $q->where('objectable_type', User::class)->where('objectable_id', 0);
            })
            ->latest('id')
            ->first();

        return ['status' => 200, 'body' => ['success' => true, 'verified' => (bool) $verifiedOtp, 'source' => $verifiedOtp ? 'otp' : null]];
    }
    private function normalizePakistaniPhone(string $number): string
    {
        $number = preg_replace('/\D/', '', $number ?? '');
        if (Str::startsWith($number, '0')) {
            return '92' . mb_substr($number, 1);
        }
        if (Str::startsWith($number, '920')) {
            return '92' . mb_substr($number, 3);
        }
        if ( ! Str::startsWith($number, '92')) {
            return '92' . $number;
        }
        return $number;
    }

    private function isTestNumber(string $normalizedPhone): bool
    {
        $cfg = (array) (config('app.whatsapp_test_numbers') ?? []);
        $normalizedCfg = array_map(function ($n) {
            $n = (string) $n;
            $n = preg_replace('/\D/', '', $n);
            if (Str::startsWith($n, '0')) {
                return '92' . mb_substr($n, 1);
            }
            if (Str::startsWith($n, '920')) {
                return '92' . mb_substr($n, 3);
            }
            if ( ! Str::startsWith($n, '92')) {
                return '92' . $n;
            }
            return $n;
        }, $cfg);
        return in_array($normalizedPhone, $normalizedCfg, true);
    }
}
