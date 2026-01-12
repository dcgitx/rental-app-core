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

    'abstract_api' => [
        'validate_vat_key' => env('ABSTRACT_API_VALIDATE_VAT_KEY'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'api_key' => env('GOOGLE_API_KEY'),
        'cloud_project_id' => env('GOOGLE_CLOUD_PROJECT_ID'),
        'client_id' => env('GOOGLE_AUTH_CLIENT_ID'),
        'client_secret' => env('GOOGLE_AUTH_CLIENT_SECRET'),
        'redirect' => env('APP_URL').env('GOOGLE_AUTH_CALLBACK_REDIRECTS'),
    ],

    'stripe' => [
        'api_key' => env('STRIPE_KEY'),
        'platform_webhook_secret' => env('STRIPE_PLATFORM_WEBHOOK_SECRET'),
        'connect_webhook_secret' => env('STRIPE_CONNECT_WEBHOOK_SECRET'),
        'identity_verification_flow' => env('STRIPE_ID_VERIFICATION_FLOW'),
    ],

    'ipinfo' => [
        'api_key' => env('IPINFO_KEY'),
    ],

    'openAi' => [
        'api_key' => env('OPEN_AI_KEY'),
    ],
    'posthog' => [
        'api_key' => env('POSTHOG_KEY'),
    ],
];
