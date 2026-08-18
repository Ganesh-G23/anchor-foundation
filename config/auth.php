<?php

return [

    'defaults' => [
        'guard' => 'web', // Default guard for Admin
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [ // Admin Authentication (Session Based)
            'driver' => 'session',
            'provider' => 'users',
        ],

        'customer' => [ // Customer Authentication (Token Based - Sanctum)
            'driver' => 'sanctum',
            'provider' => 'user_profiles',
        ],

        'admin' => [ // Admin Authentication (Token Based - Sanctum)
            'driver' => 'sanctum',
            'provider' => 'users',
        ],
        'entity' => [
            'driver' => 'sanctum',
            'provider' => 'entities',
        ],
    ],

    'providers' => [
        'users' => [ // Admin authentication
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],
        'user_profiles' => [ // Customer authentication
            'driver' => 'eloquent',
            'model' => App\Models\UserProfile::class,
        ],
        'entities' => [
            'driver' => 'eloquent',
            'model' => App\Models\EntityRegistration::class,
        ]
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
        'user_profiles' => [
            'provider' => 'user_profiles',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
