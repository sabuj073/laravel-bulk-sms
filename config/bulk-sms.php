<?php

return [
    'default' => env('BULK_SMS_DRIVER', 'http'),

    'drivers' => [
        'http' => [
            'driver' => 'http',
            'url' => env('BULK_SMS_HTTP_URL'),
            'method' => env('BULK_SMS_HTTP_METHOD', 'GET'),
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'params' => [
                'to' => env('BULK_SMS_PARAM_TO', 'number'),
                'message' => env('BULK_SMS_PARAM_MESSAGE', 'message'),
                'sender' => env('BULK_SMS_PARAM_SENDER', 'sender'),
            ],
            'auth' => [
                'type' => env('BULK_SMS_AUTH_TYPE', 'none'),
                'username' => env('BULK_SMS_USERNAME'),
                'password' => env('BULK_SMS_PASSWORD'),
                'api_key' => env('BULK_SMS_API_KEY'),
            ],
        ],

        'ssl_wireless' => [
            'driver' => 'ssl_wireless',
            'api_token' => env('SSL_SMS_API_TOKEN'),
            'sid' => env('SSL_SMS_SID'),
            'url' => 'https://smsplus.sslwireless.com/api/v3/send-sms/plain',
        ],

        'twilio' => [
            'driver' => 'twilio',
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_FROM'),
        ],
    ],
];
