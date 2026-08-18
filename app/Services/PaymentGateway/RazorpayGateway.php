<?php

namespace App\Services\PaymentGateway;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Orders;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorpayGateway implements PaymentGatewayInterface
{
    protected string $key;

    protected string $secret;

    protected ?\App\Models\PaymentGateways $gatewayModel;

    public function __construct(?\App\Models\PaymentGateways $gatewayModel = null)
    {
        $this->gatewayModel = $gatewayModel;

        if ($gatewayModel && $gatewayModel->key1 && $gatewayModel->key2) {
            $this->key = $gatewayModel->key1;
            $this->secret = $gatewayModel->key2;
        } else {
            $this->key = config('payment.razorpay.key', env('RAZORPAY_KEY', ''));
            $this->secret = config('payment.razorpay.secret', env('RAZORPAY_SECRET', ''));
        }
    }

    /**
     * {@inheritdoc}
     */
    public function createOrder(array $orderData, string $paymentMethod = 'all'): array
    {
        try {
            $api = new Api($this->key, $this->secret);

            $razorpayOrder = $api->order->create([
                'receipt' => 'donation_' . ($orderData['order_number'] ?? ''),
                'amount' => (float) ($orderData['amount'] ?? 0) * 100,
                'currency' => 'INR',
            ]);

            if (isset($razorpayOrder['error']) && ! empty($razorpayOrder['error'])) {
                return ['error' => $razorpayOrder['error']['description']];
            }

            $description = 'Order - ' . ($orderData['order_number'] ?? '') . '. Donation';
            if (! empty($orderData['cause_application_name'])) {
                $description .= ' for ' . $orderData['cause_application_name'];
            } elseif (! empty($orderData['initiative_name'])) {
                $description .= ' for ' . $orderData['initiative_name'];
            } elseif (! empty($orderData['event_name'])) {
                $description .= ' for ' . $orderData['event_name'];
            } elseif (! empty($orderData['additional_donation_name'])) {
                $description .= ' for ' . $orderData['additional_donation_name'];
            }

            $razorpayOptions = [
                'key' => $this->key,
                'description' => $description,
                'image' => 'https://img.freepik.com/free-vector/bird-colorful-logo-gradient-vector_343694-1365.jpg',
                'currency' => 'INR',
                'amount' => $razorpayOrder['amount'],
                'name' => config('app.name'),
                'order_id' => $razorpayOrder['id'],
                'prefill' => [
                    'email' => $orderData['donor_email'] ?? '',
                    'contact' => $orderData['donor_phone'] ?? '',
                    'name' => $orderData['donor_name'] ?? 'Anonymous',
                ],
                'theme' => [
                    'color' => '#53ff03',
                ],
                'method' => [
                    'card' => $paymentMethod === 'all',
                    'upi' => $paymentMethod === 'upi',
                    'netbanking' => $paymentMethod === 'all',
                    'wallet' => $paymentMethod === 'all',
                    'emi' => $paymentMethod === 'all',
                    'paylater' => $paymentMethod === 'all',
                ],
            ];

            return [
                'transaction_id' => $razorpayOrder['id'],
                'gateway' => 'RAZORPAY',
                'gateway_options' => $razorpayOptions,
            ];
        } catch (Exception $e) {
            Log::error('Exception in RazorpayGateway/createOrder: ' . $e->getMessage());

            return ['error' => 'Something went wrong while initiating Razorpay order!'];
        }
    }

    /**
     * {@inheritdoc}
     */
    public function verifyPayment(Request $request): array
    {
        $order = Orders::where('transaction_id', $request->razorpay_order_id)
            ->where('payment_status', 0)
            ->first();

        if (! $order) {
            return [
                'success' => false,
                'order' => null,
                'payment_gateway_charges' => 0,
                'transaction_response' => [],
            ];
        }

        try {
            $api = new Api($this->key, $this->secret);

            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];

            $api->utility->verifyPaymentSignature($attributes);

            $payment = $api->payment->fetch($request->razorpay_payment_id);
            $paymentArray = $payment->toArray();

            $paymentStatus = ($payment['status'] === 'captured' || $payment['status'] === 'authorized') ? 1 : 2;
            $fee = round(($paymentArray['fee'] ?? 0) / 100, 2);
            $tax = round(($paymentArray['tax'] ?? 0) / 100, 2);
            $paymentGatewayCharges = $fee + $tax;

            Log::info('Razorpay Charges Breakdown', [
                'order_id' => $order->id,
                'amount' => round(($paymentArray['amount'] ?? 0) / 100, 2),
                'fee_total' => $fee,
                'tax_component' => $tax,
                'net_processing_fee' => $fee,
            ]);

            $order->payment_status = $paymentStatus;
            $order->payment_gateway_charges = $fee;
            $order->transaction_response = json_encode($paymentArray);
            $order->save();

            return [
                'success' => $paymentStatus === 1,
                'order' => $order,
                'payment_gateway_charges' => $fee,
                'transaction_response' => $paymentArray,
            ];
        } catch (SignatureVerificationError $e) {
            Log::error('Razorpay signature verification failed', [
                'error' => $e->getMessage(),
                'order_id' => $request->razorpay_order_id ?? null,
            ]);

            return [
                'success' => false,
                'order' => $order,
                'payment_gateway_charges' => 0,
                'transaction_response' => [],
            ];
        } catch (Exception $e) {
            Log::error('Error verifying Razorpay payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order_id' => $request->razorpay_order_id ?? null,
            ]);

            return [
                'success' => false,
                'order' => $order,
                'payment_gateway_charges' => 0,
                'transaction_response' => [],
            ];
        }
    }
}
