<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'sepay' => [
        'api_token' => env('SEPAY_API_TOKEN'),
        'bank_id' => env('SEPAY_BANK_ID', 'MB'),
        'bank_name' => env('SEPAY_BANK_NAME', 'MB Bank (Ngân hàng Quân Đội)'),
        'account_no' => env('SEPAY_ACCOUNT_NO', '0000858222107'),
        'account_name' => env('SEPAY_ACCOUNT_NAME', 'HA TRIEU CHINH'),
    ],

];
