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

    'trello' => [
        'key' => env('TRELLO_KEY'), // API Key
        'token' => env('TRELLO_TOKEN'), // Server Token (for background tasks)
        'board_id' => env('TRELLO_BOARD_ID'),
        'list_id' => env('TRELLO_LIST_ID'),
        'client_id' => env('TRELLO_KEY'), // Same as Key for OAuth
        'client_secret' => env('TRELLO_SECRET'), // Needed for OAuth
        'redirect' => env('APP_URL') . '/auth/trello/callback',
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
