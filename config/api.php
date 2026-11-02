<?php

// return [
//     'base_url' => env('API_BASE_URL', 'https://tools.unibs.in'),
// ];


return [
    // Always ends with a single "/", so 'api/...' can be appended safely
    'base_url' => rtrim(env('API_BASE_URL', 'https://tools.unibs.in'), '/') . '/',

    // Fixed token issued once for the API user (preferred)
    'token'    => env('API_TOKEN'),

    // Optional fallback: used only if API_TOKEN is empty
    // 'email'    => env('API_EMAIL'),
    // 'password' => env('API_PASSWORD'),
];