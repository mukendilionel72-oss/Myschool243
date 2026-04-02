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

    /*
    |--------------------------------------------------------------------------
    | Google Gemini AI
    |--------------------------------------------------------------------------
    */

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-pro'),
        'temperature' => env('GEMINI_TEMPERATURE', 0.8),
        'max_tokens' => env('GEMINI_MAX_TOKENS', 500),
        'timeout' => env('GEMINI_TIMEOUT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Groq AI
    |--------------------------------------------------------------------------
    */

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'model' => 'mixtral-8x7b-32768',
        'temperature' => 0.8,
        'max_tokens' => 500,
    ],

    /*
    |--------------------------------------------------------------------------
    | PawaPay - Intégration Mobile Money
    |--------------------------------------------------------------------------
    */

    'pawapay' => [
        'api_key' => env('PAWAPAY_API_KEY'),
        'env' => env('PAWAPAY_ENV', 'sandbox'),
        'base_url' => env('PAWAPAY_BASE_URL', 'https://api.pawapay.io'),
        'sandbox_url' => env('PAWAPAY_SANDBOX_URL', 'https://api.sandbox.pawapay.io'), // ✅ CORRIGÉ
    ],

    /*
    |--------------------------------------------------------------------------
    | OpenAI (Alternative - Optionnel)
    |--------------------------------------------------------------------------
    */

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-3.5-turbo'),
        'temperature' => env('OPENAI_TEMPERATURE', 0.8),
        'max_tokens' => env('OPENAI_MAX_TOKENS', 500),
    ],

    /*
    |--------------------------------------------------------------------------
    | Mistral AI (Alternative - Optionnel)
    |--------------------------------------------------------------------------
    */

    'mistral' => [
        'api_key' => env('MISTRAL_API_KEY'),
        'model' => env('MISTRAL_MODEL', 'mistral-tiny'),
        'temperature' => env('MISTRAL_TEMPERATURE', 0.8),
        'max_tokens' => env('MISTRAL_MAX_TOKENS', 500),
    ],

];