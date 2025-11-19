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

    'google' => [
        'credentials_path' => env('GOOGLE_APPLICATION_CREDENTIALS'),
        'credentials_json' => env('GOOGLE_CREDENTIALS_JSON'),
    ],

    'faceplusplus' => [
        'api_key' => env('FACEPLUSPLUS_API_KEY'),
        'api_secret' => env('FACEPLUSPLUS_API_SECRET'),
        'api_url' => env('FACEPLUSPLUS_API_URL', 'https://api-us.faceplusplus.com/facepp/v3'),
    ],

    'photo_verification' => [
        'endpoint' => env('PHOTO_VERIFICATION_ENDPOINT', 'http://localhost:5000/api/verify-face'),
    ],

];
