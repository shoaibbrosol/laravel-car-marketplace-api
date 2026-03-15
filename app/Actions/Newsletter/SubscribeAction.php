<?php

declare(strict_types=1);

namespace App\Actions\Newsletter;

use App\Models\NewsletterSubscription;
use Carbon\Carbon;

final class SubscribeAction
{
    public function handle(string $email, string $source, string $ip, string $userAgent, ?int $userId = null): NewsletterSubscription
    {
        $now = Carbon::now();

        $attributes = [
            'source' => $source,
            'ip' => $ip,
            'user_agent' => $userAgent,
            'is_active' => true,
            'subscribed_at' => $now,
            'unsubscribed_at' => null,
        ];

        if ($userId) {
            $attributes['user_id'] = $userId;
        }

        return NewsletterSubscription::updateOrCreate(
            ['email' => strtolower($email)],
            $attributes
        );
    }
}
