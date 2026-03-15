<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Pest\Support\Str;
use Illuminate\Support\Facades\Http;

class SocialLoginService
{
    public function googleLogin($token)
    {
        try {
            $response = Http::get(
                'https://oauth2.googleapis.com/tokeninfo',
                ['id_token' => $token]
            );

            if ($response->failed()) {
                throw new \Exception('Invalid Google token');
            }

            $googleUser = $response->json();

            return User::updateOrCreate(
                ['email' => $googleUser['email']],
                [
                    'name' => $googleUser['name'],
                    'google_id' => $googleUser['sub'],
                    'password' => bcrypt(Str::random(16)),
                    'social_provider' => 'google'
                ]
            );
        } catch (\Throwable $th) {
            throw new \Exception($th->getMessage());
        }
    }

   public function facebookLogin($token)
{
    // Detect Limited Login (JWT token has 2 dots)
    if (substr_count($token, '.') === 2) {

        // LIMITED LOGIN (iOS)
        $jwks = Http::get('https://www.facebook.com/.well-known/oauth/openid/jwks/')->json();

        $decoded = JWT::decode($token, JWK::parseKeySet($jwks));

        $facebookUser = [
            'id' => $decoded->sub ?? null,
            'name' => $decoded->name ?? '',
            'email' => $decoded->email ?? null,
            'picture' => null
        ];

    } else {

        // CLASSIC LOGIN (Android / Web)
        $response = Http::get('https://graph.facebook.com/me', [
            'fields' => 'id,name,email,picture',
            'access_token' => $token
        ]);

        if ($response->failed()) {
            throw new \Exception('Invalid Facebook token');
        }

        $facebookUser = $response->json();
    }

    if (!isset($facebookUser['email'])) {
        throw new \Exception('Facebook account has no email');
    }

    return User::updateOrCreate(
        ['email' => $facebookUser['email']],
        [
            'name' => $facebookUser['name'],
            'facebook_id' => $facebookUser['id'],
            'password' => bcrypt(Str::random(16)),
            'social_provider' => 'facebook'
        ]
    );
}
}
