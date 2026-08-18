<?php

namespace App\Services\PaymentGateway;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Orders;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CashfreeGateway implements PaymentGatewayInterface
{
    protected string $appId;

    protected string $secretKey;

    protected string $env;


    protected string $baseUrl;

    protected ?\App\Models\PaymentGateways $gatewayModel;

    public function __construct(?\App\Models\PaymentGateways $gatewayModel = null)
    {
        $this->gatewayModel = $gatewayModel;

        if ($gatewayModel && $gatewayModel->key1 && $gatewayModel->key2) {
            $this->appId = $gatewayModel->key1;
            $this->secretKey = $gatewayModel->key2;
            $this->env = $gatewayModel->key3 ?? 'sandbox';
        } else {
            $this->appId = config('payment.cashfree.app_id', env('CASHFREE_APP_ID', ''));
            $this->secretKey = config('payment.cashfree.secret_key', env('CASHFREE_SECRET_KEY', ''));
            $this->env = config('payment.cashfree.env', env('CASHFREE_ENV', 'sandbox'));
        }

        $this->baseUrl = $this->env === 'production'
            ? 'https://api.cashfree.com/pg'
            : 'https://sandbox.cashfree.com/pg';
    }

    /**
     * {@inheritdoc}
     */
    public function createOrder(array $orderData, string $paymentMethod = 'all'): array
    {
        try {
            $orderId = 'donation_' . $orderData['order_number'];
            $amount = (float) ($orderData['amount'] ?? 0);
            $customerId = uniqid();

            $payload = [
                'order_amount' => $amount,
                'order_currency' => 'INR',
                'order_id' => $orderId,
                'customer_details' => [
                    'customer_id' => $customerId,
                    'customer_phone' => $orderData['donor_phone'] ?? '9999999999',
                    'customer_name' => $orderData['donor_name'] ?? 'Donor',
                    'customer_email' => $orderData['donor_email'] ?? null,
                ],
            ];

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-api-version' => '2025-01-01',
                'x-client-id' => $this->appId,
                'x-client-secret' => $this->secretKey,
            ])->post($this->baseUrl . '/orders', $payload);

            $body = $response->json();

            if (! $response->successful()) {
                $message = $body['message'] ?? $body['error'] ?? 'Failed to create Cashfree order';
                if (isset($body['details']) && is_array($body['details'])) {
                    $message .= ': ' . json_encode($body['details']);
                }
                Log::error('Cashfree create order failed', [
                    'status' => $response->status(),
                    'body' => $body,
                    'order_number' => $orderData['order_number'] ?? null,
                ]);

                return ['error' => $message];
            }

            $cfOrderId = $body['cf_order_id'] ?? $body['order_id'] ?? $orderId;
            $paymentSessionId = $body['payment_session_id'] ?? null;

            if (! $paymentSessionId) {
                Log::error('Cashfree create order missing payment_session_id', ['body' => $body]);

                return ['error' => 'Cashfree did not return a payment session.'];
            }

            return [
                'transaction_id' => (string) $cfOrderId,
                'gateway' => 'CASHFREE',
                'mode' => $this->env,
                'gateway_options' => [
                    'order_id' => $cfOrderId,
                    'paymentSessionId' => $paymentSessionId,
                    'order_amount' => $amount,
                    'order_currency' => 'INR',
                    'customer_details' => [
                        'customer_id' => $customerId,
                        'customer_phone' => $payload['customer_details']['customer_phone'],
                        'customer_name' => $payload['customer_details']['customer_name'],
                        'customer_email' => $payload['customer_details']['customer_email'],
                    ],
                    'app_id' => $this->appId,
                    'env' => $this->env,
                ],
            ];
        } catch (Exception $e) {
            Log::error('Exception in CashfreeGateway/createOrder: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return ['error' => 'Something went wrong while initiating Cashfree order!'];
        }
    }

    /**
     * {@inheritdoc}
     * Expects request to contain order_id (Cashfree cf_order_id, stored in Orders.transaction_id).
     */
    public function verifyPayment(Request $request): array
    {
        $orderId = $request->input('order_id');

        if (! $orderId) {
            return [
                'success' => false,
                'order' => null,
                'payment_gateway_charges' => 0,
                'transaction_response' => [],
            ];
        }

        $order = Orders::where('transaction_id', $orderId)->where('payment_status', 0)->first();

        if (! $order) {
            return [
                'success' => false,
                'order' => null,
                'payment_gateway_charges' => 0,
                'transaction_response' => [],
            ];
        }

        try {
            $orderId = 'donation_' . $order->order_number;
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-api-version' => '2025-01-01',
                'x-client-id' => $this->appId,
                'x-client-secret' => $this->secretKey,
            ])->get($this->baseUrl . '/orders/' . $orderId);

            $orderData = $response->json();

            if (! $response->successful()) {
                Log::error('Cashfree get order failed', [
                    'order_id' => $orderId,
                    'status' => $response->status(),
                    'body' => $orderData,
                ]);

                return [
                    'success' => false,
                    'order' => $order,
                    'payment_gateway_charges' => 0,
                    'transaction_response' => $orderData ?: [],
                ];
            }

            $orderStatus = $orderData['order_status'] ?? null;

            if (strtoupper((string) $orderStatus) === 'PAID') {
                $paymentStatus = 1;
                $paymentGatewayCharges = $this->getPaymentGatewayCharges($orderId);
            } else {
                $paymentStatus = 2;
                $paymentGatewayCharges = 0;
            }

            $order->payment_status = $paymentStatus;
            $order->payment_gateway_charges = $paymentGatewayCharges;
            $order->transaction_response = json_encode($orderData);
            $order->save();

            return [
                'success' => $paymentStatus === 1,
                'order' => $order,
                'payment_gateway_charges' => $paymentGatewayCharges,
                'transaction_response' => $orderData,
            ];
        } catch (Exception $e) {
            Log::error('Error verifying Cashfree payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order_id' => $orderId,
            ]);

            return [
                'success' => false,
                'order' => $order,
                'payment_gateway_charges' => 0,
                'transaction_response' => [],
            ];
        }
    }

    private function getPaymentGatewayCharges($orderId)
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-api-version' => '2025-01-01',
                'x-client-id' => $this->appId,
                'x-client-secret' => $this->secretKey,
            ])->get($this->baseUrl . '/orders/' . $orderId . '/payments');

            $paymentData = $response->json();

            if (! $response->successful()) {
                Log::error('Cashfree get order failed', [
                    'order_id' => $orderId,
                    'status' => $response->status(),
                    'body' => $paymentData,
                ]);

                return 0;
            }

            $paymentCharges = $paymentData[0]['payment_surcharge'] ?? [];
            $serviceCharges = $paymentCharges['payment_surcharge_service_charge'] ?? 0;
            $tax = $paymentCharges['payment_surcharge_service_tax'] ?? 0;

            $paymentGatewayCharges = (float) $serviceCharges + (float) $tax;

            return $paymentGatewayCharges;
        } catch (Exception $e) {
            Log::error('Error verifying Cashfree payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order_id' => $orderId,
            ]);

            return 0;
        }
    }
}
