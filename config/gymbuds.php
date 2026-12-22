<?php

return [
    'jwt_secret' => env('JWT_SECRET', ''),
    'jwt_ttl_days' => (int) env('JWT_TTL_DAYS', 30),

    'cron_secret' => env('CRON_SECRET', ''),

    'admin' => [
        'name' => env('ADMIN_NAME', 'BodyMaxxing Admin'),
        'mobile' => env('ADMIN_MOBILE', 'admin'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD', ''),
    ],

    'defaults' => [
        'monthly_fee' => (int) env('DEFAULT_MONTHLY_FEE', 499),
        'upi_id' => env('DEFAULT_ADMIN_UPI_ID', ''),
        'upi_name' => env('DEFAULT_ADMIN_UPI_NAME', 'BodyMaxxing'),
        'app_version' => env('DEFAULT_APP_VERSION', '1.0.0'),
        'apk_url' => env('DEFAULT_APK_URL', ''),
    ],

    'timezone' => env('GYMBUDS_TIMEZONE', 'Asia/Kolkata'),
    'upload_dir' => 'uploads',
    'max_upload_kb' => 5120,

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY', ''),
        'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
        'timeout' => (int) env('GEMINI_TIMEOUT', 45),
    ],
];
