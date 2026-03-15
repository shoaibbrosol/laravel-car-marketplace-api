<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\Auth\MessageResource;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
class ResetPasswordController extends Controller
{
    public function __invoke(ResetPasswordRequest $request)
    {
        $token = PasswordResetToken::where('token_lookup', hash('sha256', $request->token))
        ->where('status', 1)
        ->first();

        if ($token) {
            $token->status = 0;
            $token->save();
            $user = User::where('id', $token->user_id)->first();
            $user->password = bcrypt($request->password);
            $user->save();

            return (new MessageResource([
                'status'  => 'success',
                'message' => 'Password reset successful. You can now log in.',
            ]))
            ->response()
            ->setStatusCode(200);
        }

        return (new MessageResource([
            'status'  => 'failure',
            'message' => 'Token Invalid',
        ]))
        ->response()
        ->setStatusCode(422); // Unprocessable Entity for invalid token
    }
}
