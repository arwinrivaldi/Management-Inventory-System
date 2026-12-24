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

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
        ],

    // AI Assistant IMS (SumoPod, API OpenAI-compatible)
    'sumopod' => [
        'key' => env('SUMOPOD_API_KEY'),
        'base_url' => rtrim(env('SUMOPOD_BASE_URL', 'https://ai.sumopod.com/v1'), '/'),
        'model' => env('SUMOPOD_MODEL', 'glm-5.3-flash'),
        'timeout' => (int) env('SUMOPOD_TIMEOUT', 120),
        // false = jangan kirim parameter "tools" (kalau model tidak mendukung function calling)
        'tools' => filter_var(env('SUMOPOD_TOOLS', true), FILTER_VALIDATE_BOOLEAN),
        'embedding_model' => env(
            'SUMOPOD_EMBEDDING_MODEL',
            'text-embedding-3-small'
        ),
        // RAG di widget IMSAgent: potongan dokumen dengan skor kemiripan >= rag_min_score
        // (0-1) disisipkan ke prompt sebagai sumber jawaban. rag=false untuk mematikan.
        'rag' => filter_var(env('SUMOPOD_RAG', true), FILTER_VALIDATE_BOOLEAN),
        // Batas token jawaban widget (termasuk token 'berpikir' model reasoning)
        'max_tokens' => (int) env('SUMOPOD_MAX_TOKENS', 4096),
        'rag_min_score' => (float) env('SUMOPOD_RAG_MIN_SCORE', 0.30),
        'rag_limit' => (int) env('SUMOPOD_RAG_LIMIT', 4),
    ],

    'imsagent' => [
        'api_key' => env('IMSAGENT_API_KEY'),
        'user_id' => env('IMSAGENT_USER_ID'),
    ],

];
