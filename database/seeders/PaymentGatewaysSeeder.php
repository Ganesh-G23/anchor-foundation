<?php

namespace Database\Seeders;

use App\Models\PaymentGateways;
use Illuminate\Database\Seeder;

class PaymentGatewaysSeeder extends Seeder
{
    /**
     * Seed the payment_gateways table with Razorpay, Cashfree, and PhonePe (inactive stubs).
     * Razorpay is active by default; credentials can be set in .env (RAZORPAY_KEY, RAZORPAY_SECRET)
     * or later in the admin panel via key1/key2.
     */
    public function run(): void
    {
        $gateways = [
            [
                'name' => 'razorpay',
                'payment_gateway_name' => 'Razorpay',
                'key1' => 'rzp_test_SENgCnBBonxZEu',
                'key2' => 'D12OV3SA4cPhf51r8eWxlPfF',
                'key3' => null,
                'key4' => null,
                'key5' => null,
                'status' => 1,
            ],
            [
                'name' => 'cashfree',
                'payment_gateway_name' => 'Cashfree',
                'key1' => null,
                'key2' => null,
                'key3' => null,
                'key4' => null,
                'key5' => null,
                'status' => 0,
            ],
            [
                'name' => 'phonepe',
                'payment_gateway_name' => 'PhonePe',
                'key1' => null,
                'key2' => null,
                'key3' => null,
                'key4' => null,
                'key5' => null,
                'status' => 0,
            ],
        ];

        foreach ($gateways as $gateway) {
            PaymentGateways::updateOrCreate(
                ['name' => $gateway['name']],
                $gateway
            );
        }
    }
}
