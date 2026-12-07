<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file stores credentials and configuration for third-party
    | services used by the application.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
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

    /*
    |--------------------------------------------------------------------------
    | SMS Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Semaphore is used as the SMS provider.
    | SMS remains disabled until explicitly enabled.
    |
    */

    'sms' => [

        'enabled' => env('SMS_ENABLED', false),

        'provider' => env('SMS_PROVIDER', 'semaphore'),

        'semaphore' => [

            'api_key' => env('SEMAPHORE_API_KEY'),

            'sender_name' => env('SEMAPHORE_SENDER_NAME'),

            'url' => 'https://api.semaphore.co/api/v4/messages',

            'timeout' => 15,

        ],

    ],

];
