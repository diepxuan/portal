<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Áp dụng cho toàn bộ route /api/* để app mobile (Expo) gọi được.
    |
    | Lưu ý quan trọng:
    | - App native (iOS/Android của Expo) KHÔNG bị CORS vì không phải browser.
    | - CORS chỉ cần khi:
    |   1. Chạy Expo Web (`expo start --web`) để debug
    |   2. App dùng WebView / Capacitor
    | - `supports_credentials` để false vì API dùng Bearer token, không dùng cookie.
    |   Nếu để true mà allowed_origins là '*' thì browser sẽ từ chối.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env(
            'CORS_ALLOWED_ORIGINS',
            implode(',', [
                'http://localhost:8081',    // Expo Web dev (Metro bundler)
                'http://localhost:19006',   // Expo Web dev (legacy port)
                'http://127.0.0.1:8081',
            ])
        ))
    ))),

    // Cho phép origin động ở môi trường dev — Expo đổi port/IP liên tục
    // (LAN IP, tunnel, nhiều máy dev khác nhau).
    //
    // Dùng env() trực tiếp (KHÔNG dùng app()->environment()) vì file config
    // được load trước khi application boot — gọi app() ở đây gây
    // "Target class [env] does not exist".
    'allowed_origins_patterns' => env('APP_ENV', 'production') === 'local'
        ? [
            '#^http://localhost:\d+$#',
            '#^http://127\.0\.0\.1:\d+$#',
            '#^http://192\.168\.\d{1,3}\.\d{1,3}:\d+$#',
            '#^http://10\.\d{1,3}\.\d{1,3}\.\d{1,3}:\d+$#',
            '#^https://[a-z0-9-]+\.exp\.direct$#',   // Expo tunnel
        ]
        : [],

    'allowed_headers' => ['*'],

    // Cho client web (Expo Web) đọc được ngữ cảnh server trả về.
    // App native không bị CORS nên không cần, nhưng khai báo để đồng nhất.
    'exposed_headers' => [
        'X-Company-Id',
        'X-Year',
    ],

    'max_age' => 0,

    // Bearer token -> không cần cookie, nên để false.
    'supports_credentials' => false,
];
