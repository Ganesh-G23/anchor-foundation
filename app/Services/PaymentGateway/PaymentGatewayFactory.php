<?php

namespace App\Services\PaymentGateway;

use App\Contracts\PaymentGatewayInterface;
use App\Models\PaymentGateways;
use InvalidArgumentException;

class PaymentGatewayFactory
{
    /**
     * Get the payment gateway implementation for the given gateway id.
     *
     * @param int $paymentGatewayId Primary key of payment_gateways table.
     * @return PaymentGatewayInterface
     * @throws InvalidArgumentException If gateway not found, disabled, or implementation not configured.
     */
    public function getGateway(int $paymentGatewayId): PaymentGatewayInterface
    {
        if ($paymentGatewayId === 0) {
            $gateway = PaymentGateways::where('status', 1)->first();
            if (!$gateway) {
                throw new InvalidArgumentException('No active payment gateway configured. Please set default_payment_gateway_id or add an active gateway.');
            }
        } else {
            $gateway = PaymentGateways::find($paymentGatewayId);
            if (!$gateway) {
                throw new InvalidArgumentException("Payment gateway with id [{$paymentGatewayId}] not found.");
            }
        }

        if ((int) $gateway->status !== 1) {
            throw new InvalidArgumentException("Payment gateway [{$gateway->payment_gateway_name}] is disabled.");
        }

        $name = strtolower(trim($gateway->name));
        $class = config("payment.gateways.{$name}");

        if (!$class || !class_exists($class)) {
            throw new InvalidArgumentException("No implementation configured for payment gateway [{$name}].");
        }

        return new $class($gateway);
    }

    /**
     * Get the payment gateway implementation by name (e.g. 'razorpay').
     * Uses the first active gateway row with that name, or config fallback for credentials.
     *
     * @param string $name Gateway name (razorpay, cashfree, phonepe).
     * @return PaymentGatewayInterface
     */
    public function getGatewayByName(string $name): PaymentGatewayInterface
    {
        $name = strtolower(trim($name));
        $gateway = PaymentGateways::where('name', $name)->where('status', 1)->first();
        $class = config("payment.gateways.{$name}");

        if (!$class || !class_exists($class)) {
            throw new InvalidArgumentException("No implementation configured for payment gateway [{$name}].");
        }

        return new $class($gateway);
    }
}
