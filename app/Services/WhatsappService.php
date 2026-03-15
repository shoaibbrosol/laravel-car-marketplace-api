<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

final class WhatsappService
{
    public static function sendWhatsappMessage(string $phoneNumber, string $message): bool|string
    {
        try {
            $url = config('app.whats_app_api_url');
            $id  = config('app.whats_app_api_key');
            $token = config('app.whats_app_api_token');
            if (empty($url) || empty($id) || empty($token)) {
                throw new Exception('WhatsApp API configuration is missing');
            }

            $checkAvailability = $url . '/waInstance' . $id . '/checkWhatsapp/' . $token;
            $checkStatus = $url . '/waInstance' . $id . '/getStatusInstance/' . $token;
            $sendMessage = $url . '/waInstance' . $id . '/sendMessage/' . $token;

            $normalized = self::normalizePakistaniPhoneNumber($phoneNumber);
            $chatId = $normalized . '@c.us';

            $user = User::where('phone_number', $normalized)->first();

            if ($user) {
                if ($user->whats_app) {
                    $status = self::checkInstanceOnline($checkStatus);
                    if (true !== $status['ok']) {
                        return $status['error'];
                    }
                    if (true !== $status['online']) {
                        return 'WhatsApp Link status is offline';
                    }

                    $send = self::sendMessage($sendMessage, $chatId, $message);
                    if (true === $send) {
                        $user->update(['last_sms' => now()]);
                        return true;
                    }
                    return $send; // error body

                }

                $exists = self::checkWhatsappExists($checkAvailability, $normalized);
                if (true !== $exists['ok']) {
                    return $exists['error'];
                }
                if (true !== $exists['exists']) {
                    return 'WhatsApp not exist on this number';
                }

                $status = self::checkInstanceOnline($checkStatus);
                if (true !== $status['ok']) {
                    return $status['error'];
                }
                if (true !== $status['online']) {
                    return 'WhatsApp Link status is offline';
                }

                $send = self::sendMessage($sendMessage, $chatId, $message);
                if (true === $send) {
                    $user->update(['whats_app' => 1,'last_sms' => now()]);
                    return true;
                }
                return $send; // error body
            }
            $exists = self::checkWhatsappExists($checkAvailability, $normalized);
            if (true !== $exists['ok']) {
                return $exists['error'];
            }
            if (true !== $exists['exists']) {
                return 'WhatsApp not exist on this number';
            }
            $status = self::checkInstanceOnline($checkStatus);
            if (true !== $status['ok']) {
                return $status['error'];
            }
            if (true !== $status['online']) {
                return 'WhatsApp Link status is offline';
            }
            $send = self::sendMessage($sendMessage, $chatId, $message);
            if (true === $send) {
                return true;
            }
            return $send; // error body
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    private static function checkWhatsappExists(string $checkAvailabilityUrl, string $normalizedPhone): array
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($checkAvailabilityUrl, [
            'phoneNumber' => $normalizedPhone,
        ]);

        if ( ! $response->successful()) {
            return ['ok' => false, 'error' => $response->body()];
        }

        $data = $response->json();
        return ['ok' => true, 'exists' => (bool) ($data['existsWhatsapp'] ?? false)];
    }

    private static function checkInstanceOnline(string $checkStatusUrl): array
    {
        $response = Http::get($checkStatusUrl);
        if ( ! $response->successful()) {
            return ['ok' => false, 'error' => $response->body()];
        }
        $data = $response->json();
        return ['ok' => true, 'online' => ($data['statusInstance'] ?? null) === 'online'];
    }

    private static function sendMessage(string $sendMessageUrl, string $chatId, string $message): bool|string
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($sendMessageUrl, [
            'chatId' => $chatId,
            'message' => $message,
        ]);

        if ($response->successful()) {
            return true;
        }
        return $response->body();
    }

    private static function normalizePakistaniPhoneNumber($number)
    {
        // Remove all non-numeric characters
        $number = preg_replace('/\D/', '', $number);

        // If number starts with '0' -> replace with '92'
        if (Str::startsWith($number, '0')) {
            $number = '92' . mb_substr($number, 1);
        }

        // If number starts with '920' -> remove the extra 0
        elseif (Str::startsWith($number, '920')) {
            $number = '92' . mb_substr($number, 3);
        }

        // If number does not start with '92', add it
        elseif ( ! Str::startsWith($number, '92')) {
            $number = '92' . $number;
        }

        return $number;
    }
}
