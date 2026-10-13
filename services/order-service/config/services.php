<?php

return [
    'internal' => ['token' => env('INTERNAL_API_TOKEN')],
    'function'=>['url'=>env('FUNCTION_URL','http://order-confirmation:8080/2015-03-31/functions/function/invocations'),'token'=>env('FUNCTION_TOKEN')],
    'user' => ['url' => env('USER_SERVICE_URL', 'http://user-service')],
    'product' => ['url' => env('PRODUCT_SERVICE_URL', 'http://product-service')],
    'iyzico' => ['api_key'=>env('IYZICO_API_KEY'), 'secret_key'=>env('IYZICO_SECRET_KEY'),
        'base_url'=>env('IYZICO_BASE_URL','https://sandbox-api.iyzipay.com'), 'callback_url'=>env('IYZICO_CALLBACK_URL')],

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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];
