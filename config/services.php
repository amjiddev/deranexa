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

    'adsense' => [
        'client_id' => env('ADSENSE_CLIENT_ID', 'ca-pub-xxxxxxxxxxxxxxxx'),
        'ad_slot' => env('ADSENSE_AD_SLOT', '0000000000'),
        'slots' => [
            'homepage' => env('ADSENSE_SLOT_HOMEPAGE', '0000000000'),
            'sidebar' => env('ADSENSE_SLOT_SIDEBAR', '1111111111'),
            'footer' => env('ADSENSE_SLOT_FOOTER', '2222222222'),
        ],
        'enabled' => env('ADSENSE_ENABLED', false),
    ],

    'google_analytics' => [
        'id' => env('GOOGLE_ANALYTICS_ID', ''),
    ],

];
