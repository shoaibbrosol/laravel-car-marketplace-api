<?php

declare(strict_types=1);

namespace App\Services\Admin\v1\Sanctum;

use Laravel\Sanctum\NewAccessToken;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Symfony\Component\Clock\now;

class DeviceTokenService
{
    public function createOrReplaceToken(User $user, string $deviceId, ?string $deviceName = null, $remember_me = false): NewAccessToken
    {
        // Optional: Ensure the model uses HasApiTokens
        if (!method_exists($user, 'tokens')) {
            throw new \InvalidArgumentException('User model must use HasApiTokens trait.');
        }

        // Delete old token for this device
        $user->tokens()->where('device_id', $deviceId)->delete();

        $time = Carbon::now()->addYear();
        // $time = Carbon::now()->addMinutes(2);
        if ($remember_me) {
            $time = Carbon::now()->addMonths(2);
        }
        // Create a new token
        $tokenResult = $user->createToken(
            $deviceName ?? 'Unknown Device',
            ['*'],
            $time
        );

        // Set custom fields on this token (expires_at, device_id, device_name)
        $token = $tokenResult->accessToken;
        $token->device_id = $deviceId;
        $token->device_name = $deviceName;
        $token->expires_at = $time;
        $token->save();

        return $tokenResult;
    }

    public function checkToken(Request $request)
    {
        $token = $request->header('Authorization');
        if (!$token) {
            return [
                'status' => false,
                'message' => 'Token not found'
            ];
        }

        $exploded_token = explode('Bearer ', $token);
        if (!empty($exploded_token[1])) {
            $exploded_token = explode('|', $exploded_token[1]);
            if (!empty($exploded_token[0])) {
                $token_entry = DB::table('personal_access_tokens')
                    ->where('id', $exploded_token[0])
                    ->first();
                if ($token_entry) {
                    $expiry = Carbon::parse($token_entry->expires_at);
                    if ($expiry->lt(Carbon::now())) {
                        return [
                            'status' => false,
                            'message' => 'Token Expired'
                        ];
                    }

                    return [
                        'status' => true,
                        'message' => 'Token Valid'
                    ];
                }
                return [
                    'status' => false,
                    'message' => 'Token not found'
                ];
            }
        }

        return [
            'status' => false,
            'message' => 'Something went wrong with token'
        ];
    }
}
