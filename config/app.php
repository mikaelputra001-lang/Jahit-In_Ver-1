<?php

return [
    'name' => env('APP_NAME', 'Jahit-In'),
    'env' => env('APP_ENV', 'local'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOL),
    'url' => rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'),
    'key' => env('APP_KEY', ''),
    'demo' => filter_var(env('APP_DEMO', false), FILTER_VALIDATE_BOOL),
    'timezone' => 'Asia/Jakarta',
    'city' => 'Yogyakarta',

    'db' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'database' => env('DB_DATABASE', 'jahitin'),
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
    ],

    'session' => [
        'name' => env('SESSION_NAME', 'jahitin_session'),
        'lifetime' => (int) env('SESSION_LIFETIME', 120),
    ],

    'uploads' => [
        'max_mb' => (int) env('UPLOAD_MAX_MB', 5),
        'public_dir' => BASE_PATH . '/public/uploads',
        'private_dir' => BASE_PATH . '/storage/private',
    ],

    'fees' => [
        'commission_percent' => 10,
        'visit_base_fee' => 10000,
        'visit_per_km' => 3000,
        'dp_percent' => 30,
        'permak_full_payment_threshold' => 100000,
        'auto_confirm_days' => 3,
        'revision_days' => 7,
    ],
];
