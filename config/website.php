<?php

return [
    'api_base_url' => rtrim(env('WEBSITE_API_BASE_URL', rtrim(env('APP_URL', 'http://localhost'), '/') . '/api/v1/frontend'), '/'),
];
