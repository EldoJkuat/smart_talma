<?php

return [
    'enabled' => env('MPESA_ENABLED', false),
    'environment' => env('MPESA_ENV', 'sandbox'),
    'base_url' => env('MPESA_BASE_URL', 'https://sandbox.safaricom.co.ke'),
    'consumer_key' => env('MPESA_CONSUMER_KEY'),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
    'business_short_code' => env('MPESA_SHORTCODE'),
    'passkey' => env('MPESA_PASSKEY'),
    'till_number' => env('MPESA_TILL_NUMBER'),
    'callback_url' => env('MPESA_CALLBACK_URL'),
    'result_url' => env('MPESA_RESULT_URL'),
    'timeout_url' => env('MPESA_TIMEOUT_URL'),
    'pull_transaction_enabled' => env('MPESA_PULL_TRANSACTION_ENABLED', false),
];
