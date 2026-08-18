<?php

namespace App\Services\PaymentGateway;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Orders;
use Illuminate\Http\Request;

class PhonePeGateway implements PaymentGatewayInterface
{
    protected ?\App\Models\PaymentGateways $gatewayModel;

    public function __construct(?\App\Models\PaymentGateways $gatewayModel = null)
    {
        $this->gatewayModel = $gatewayModel;
    }

    /**
     * {@inheritdoc}
     */
    public function createOrder(array $orderData, string $paymentMethod = 'all'): array
    {
        return [
            'error' => 'PhonePe payment gateway is not implemented yet. Please use Razorpay or another gateway.',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function verifyPayment(Request $request): array
    {
        $merchantTransactionId = $request->input('merchantTransactionId') ?? $request->input('transactionId');
        $order = $merchantTransactionId
            ? Orders::where('transaction_id', $merchantTransactionId)->where('payment_status', 0)->first()
            : null;

        return [
            'success' => false,
            'order' => $order,
            'payment_gateway_charges' => 0,
            'transaction_response' => [],
        ];
    }
}
