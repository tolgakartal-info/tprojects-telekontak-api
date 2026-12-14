<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'https://tolgakartal.byethost24.com',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://localhost:5050',
        'http://127.0.0.1:5050',
        'https://dartpad.dev',
    ],
    

    'allowed_origins_patterns' => [
        '#^https?://(localhost|127\.0\.0\.1)(:\d+)?$#',
        '#^https?://\d{1,3}(?:\.\d{1,3}){3}:5050$#',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];