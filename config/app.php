<?php

/**
 * FlowFinance Application Configuration
 */

return [
    'name'     => 'FlowFinance',
    'version'  => '1.0.0',
    'url'      => 'http://localhost/FlowFinance/public',
    'env'      => 'development', // production | development
    'debug'    => true,
    'timezone' => 'Asia/Jakarta',
    'locale'   => 'id_ID',
    'currency' => 'IDR',
    'key'      => 'flowfinance-secret-key-2026-change-in-production',

    // Session
    'session' => [
        'name'     => 'ff_session',
        'lifetime' => 7200, // 2 hours
    ],

    // Upload
    'upload' => [
        'max_size'      => 10 * 1024 * 1024, // 10MB
        'allowed_types' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'receipt_path'  => __DIR__ . '/../storage/receipts/',
        'savings_path'  => __DIR__ . '/../storage/savings/',
        'avatar_path'   => __DIR__ . '/../storage/avatars/',
    ],

    // OCR
    'ocr' => [
        'api_key'        => 'K85552137288957',
        'api_url'        => 'https://api.ocr.space/parse/image',
        'lang'           => 'ind',        // Language code untuk OCR.space (ind = Indonesian, eng = English)
        'temp_path'      => __DIR__ . '/../storage/temp/',
    ],

    // Pagination
    'per_page' => 15,
];
