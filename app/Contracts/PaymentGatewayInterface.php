<?php

namespace App\Contracts;

use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * Create an order with the payment gateway and return data for the frontend.
     *
     * @param array $orderData Normalized array with order_number, amount, donor_name, donor_email, donor_phone, and optional description fields (cause_application_name, initiative_name, event_name, additional_donation_name).
     * @param string $paymentMethod Payment method preference (e.g. 'all', 'upi').
     * @return array On success: ['transaction_id' => string, 'gateway_options' => array]. On failure: ['error' => string].
     */
    public function createOrder(array $orderData, string $paymentMethod = 'all'): array;

    /**
     * Verify a payment from the gateway callback/redirect request.
     * Implementation finds the order from the request, verifies with the gateway API, and returns a normalized result.
     *
     * @param Request $request The HTTP request containing gateway-specific verification params.
     * @return array ['success' => bool, 'order' => \App\Models\Orders, 'payment_gateway_charges' => float, 'transaction_response' => array]. On failure, success is false; order may still be set for controller to update.
     */
    public function verifyPayment(Request $request): array;
}
