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

    // Public lab-reports portal (patient result viewing site)
    'payment' => [
        // Default in-person method shown on bills
        'default_method' => env('PAYMENT_DEFAULT_METHOD', 'Cash'),
        'currency' => env('PAYMENT_CURRENCY', 'NPR'),

        // Khalti — https://docs.khalti.com (sandbox: https://dev.khalti.com)
        'khalti' => [
            'enabled' => (bool) env('KHALTI_ENABLED', false),
            'base_url' => env('KHALTI_BASE_URL', 'https://dev.khalti.com'),
            'secret_key' => env('KHALTI_SECRET_KEY', ''),
        ],

        // eSewa — https://developer.esewa.com.np
        'esewa' => [
            'enabled' => (bool) env('ESEWA_ENABLED', false),
            'base_url' => env('ESEWA_BASE_URL', 'https://uat.esewa.com.np'),
            'merchant_code' => env('ESEWA_MERCHANT_CODE', ''),
        ],

        // IME Pay — https://developer.imepay.com.np
        'imepay' => [
            'enabled' => (bool) env('IMEPAY_ENABLED', false),
            'base_url' => env('IMEPAY_BASE_URL', 'https://webpayment.imepay.com.np:8443'),
            'merchant_code' => env('IMEPAY_MERCHANT_CODE', ''),
            'module_id' => env('IMEPAY_MODULE_ID', ''),
        ],
    ],

    'search' => [
        // database | elasticsearch
        'driver' => env('SEARCH_DRIVER', 'database'),
        // Only used when driver === elasticsearch
        'elasticsearch_host' => env('ELASTICSEARCH_HOST', 'http://localhost:9200'),
    ],

    'lab_report' => [
        'base_url' => env('LAB_REPORT_BASE_URL'),
        'api_token' => env('LAB_REPORT_API_TOKEN'),
        'sms' => env('LAB_REPORT_SMS', 'N'),
    ],

];
