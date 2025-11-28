<?php

return [
    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    'paypal' => [
        'mode' => env('PAYPAL_MODE', 'sandbox'),
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'secret' => env('PAYPAL_SECRET'),
    ],

    'khqr' => [
        'api_token' => env('KHQR_API_TOKEN'),
        'api_url' => env('KHQR_API_URL', 'https://api-bakong.nbc.gov.kh'),
        'bakong_account_id' => env('KHQR_BAKONG_ACCOUNT_ID'),
        'merchant_name' => env('KHQR_MERCHANT_NAME'),
        'merchant_city' => env('KHQR_MERCHANT_CITY', 'Phnom Penh'),
        'merchant_id' => env('KHQR_MERCHANT_ID'),
        'acquiring_bank' => env('KHQR_ACQUIRING_BANK'),
        'mobile_number' => env('KHQR_MOBILE_NUMBER'),
        'qr_expiry_minutes' => env('KHQR_EXPIRY_MINUTES', 3),
    ],
];
