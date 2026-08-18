<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway Implementations
    |--------------------------------------------------------------------------
    | Maps gateway name (from payment_gateways.name) to implementation class.
    | Key mapping for credentials stored in payment_gateways table:
    | - Razorpay: key1=key, key2=secret
    | - Cashfree: key1=app_id, key2=secret_key, key3=env (sandbox/live)
    | - PhonePe:  key1=merchant_id, key2=salt_key, key3=env (sandbox/production)
    */

    'gateways' => [
        'razorpay' => \App\Services\PaymentGateway\RazorpayGateway::class,
        'cashfree' => \App\Services\PaymentGateway\CashfreeGateway::class,
        'phonepe' => \App\Services\PaymentGateway\PhonePeGateway::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Default credentials (env fallback when not stored in DB)
    |--------------------------------------------------------------------------
    */

    'razorpay' => [
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
    ],

    'cashfree' => [
        'app_id' => env('CASHFREE_APP_ID'),
        'secret_key' => env('CASHFREE_SECRET_KEY'),
        'env' => env('CASHFREE_ENV', 'sandbox'),
    ],

    'phonepe' => [
        'merchant_id' => env('PHONEPE_MERCHANT_ID'),
        'salt_key' => env('PHONEPE_SALT_KEY'),
        'salt_index' => env('PHONEPE_SALT_INDEX', 1),
        'env' => env('PHONEPE_ENV', 'sandbox'),
    ],

];
