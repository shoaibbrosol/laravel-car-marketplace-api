<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // firebase configurations
    'firebase' => [
        'project_id' => env('FIREBASE_PROJECT_ID', null),
        'google_application_credentials' => env('GOOGLE_APPLICATION_CREDENTIALS', null),
    ],

    'facebook' => [
        'pixel_id'    => env('FB_PIXEL_ID', ''),
        'access_token'=> env('FB_ACCESS_TOKEN', ''),
    ],

    'ga4' => [
        'measurement_id' => env('GA4_MEASUREMENT_ID', ''),
        'api_secret'     => env('GA4_API_SECRET', ''),
        'debug' => env('GA4_DEBUG', false),
    ],

];
