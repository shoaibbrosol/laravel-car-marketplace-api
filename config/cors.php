<?php

declare(strict_types=1);

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'admin/v1/*', 'client/v1/*' , 'storage/*','otp/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:3000',
        'http://localhost:3001',
        'http://wisewheels.local',
        'https://wisewheels.local',
        'https://ww-dev-admin.wisemark3t.com',
        'https://ww-dev-client.wisemark3t.com',
        'https://ww-dev-api.wisemark3t.com',
        'https://ww-release-admin.wisemark3t.com',
        'https://ww-release-client.wisemark3t.com',
        'https://ww-release-api.wisemark3t.com',
        'https://api.wisewheels.com.pk',
        'https://wisewheels.com.pk',
        'https://admin.wisewheels.com.pk',
    ],

    'allowed_origins_patterns' => [
        '^https://.*\.wisemark3t\.com$',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
