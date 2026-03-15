<?php

    namespace App\Actions\General;

    use App\Services\SocialLoginService;

    class SocialLoginAction
    {
        public function handle($token, $provider)
        {
            try {
                $socialLoginService = new SocialLoginService();
                if ($provider === 'google') {
                    return $socialLoginService->googleLogin($token);
                } elseif ($provider === 'facebook') {
                    return $socialLoginService->facebookLogin($token);
                } elseif ($provider === 'apple') {
                    // Implement Apple login logic here
                } else {
                    throw new \Exception('Unsupported provider');
                }
            } catch (\Throwable $th) {
                throw new \Exception($th->getMessage());
            }
        }
    }
