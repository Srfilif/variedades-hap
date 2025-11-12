<?php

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
'whatsapp' => [
        'number' => env('WHATSAPP_NUMBER', null), // Ej: 573001234567
           'url' => env('WHATSAPP_SERVICE_URL', 'http://localhost:3000'),
    'token' => env('WHATSAPP_SERVICE_TOKEN'),
    ],
    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'whatsapp_microservice' => [
        'url' => env('WHATSAPP_MICROSERVICE_URL', 'http://localhost:3000'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

];
