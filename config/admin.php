<?php

return [
    'api_base_url' => env('ADMIN_API_BASE_URL', rtrim(env('APP_URL', 'http://localhost'), '/') . '/api/v1/admin'),
    'session_token_key' => 'admin_token',
    'session_user_key' => 'admin_user',
];
