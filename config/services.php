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

    /*
     * Brevo: API transaccional para los SMS de recuperación de contraseña (el correo sale por SMTP).
     * El remitente admite hasta 11 letras o números, sin espacios.
     */
    'brevo' => [
        'api_key' => env('BREVO_API_KEY'),
        'sms_sender' => env('BREVO_SMS_SENDER', 'SEIBI'),
    ],

    /*
     * Twilio Voice: llamada telefónica que dicta el código de recuperación de contraseña.
     * TWILIO_FROM es un número de Twilio con capacidad de voz, en formato internacional (+1...).
     */
    'twilio' => [
        'account_sid' => env('TWILIO_ACCOUNT_SID'),
        'auth_token' => env('TWILIO_AUTH_TOKEN'),
        'from' => env('TWILIO_FROM'),
    ],

    'serpapi' => [
        'api_key' => env('SERPAPI_API_KEY'),
        'location' => env('SERPAPI_LOCATION', 'Mexico'),
        'search_cache_minutes' => (int) env('SERPAPI_SEARCH_CACHE_MINUTES', 360),
        'details_cache_minutes' => (int) env('SERPAPI_DETAILS_CACHE_MINUTES', 60),
    ],

];
