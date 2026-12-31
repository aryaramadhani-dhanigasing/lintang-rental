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

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    ],

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    ],

    'bank_accounts' => [
        [
            'bank' => 'Bank BCA',
            'number' => '8290-0011-22',
            'raw_number' => '8290001122',
            'holder' => 'PT Lintang Rental Transportasi',
        ],
        [
            'bank' => 'Bank Mandiri',
            'number' => '140-00-1234567-8',
            'raw_number' => '1400012345678',
            'holder' => 'PT Lintang Rental Transportasi',
        ],
    ],

    'business' => [
        'name' => 'Lintang-Rental',
        'legal_name' => 'PT Lintang Rental Transportasi',
        'whatsapp_number' => '6283825265732',
        'whatsapp_display' => '0838-2526-5732',
        'pool_address' => 'Jl. Letjen Sutoyo (JPVH+5J4), Krajan Kulon, Waru — Area Terminal Purabaya (Bungurasih), Perbatasan Surabaya Selatan – Sidoarjo, Jawa Timur',
        'pool_lat' => -7.357114,
        'pool_lng' => 112.729093,
        'pool_maps_url' => 'https://maps.app.goo.gl/NwZTaP69AHjS6C6V7',
        'logo_path' => 'images/lintangrental-logo.png',
    ],

];
