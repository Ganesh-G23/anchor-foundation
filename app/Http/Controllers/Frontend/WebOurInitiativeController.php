<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OurInitiative;
use App\Models\Orders;
use App\Models\Project;
use App\Models\InitiativeDonation;
use App\Exceptions\ApiStatusZeroException;
use App\Services\PaymentGateway\PaymentGatewayFactory;
use InvalidArgumentException;

class WebOurInitiativeController extends Controller
{
    function getOurInitiative(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $ourinitiative = OurInitiative::where('slug', $slug)->first();

            if (!$ourinitiative) {
                throw new ApiStatusZeroException('Our Initiative not found!');
            }

            $this->response['data'] = [
                'our_initiative' => $ourinitiative,
            ];
            return response()->json($this->response);
        });
    }

    function ourInitiativesList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $currentProjects = OurInitiative::where('initiative_status', 1)->where('status', 1)->orderBy('created_at', 'desc')->get();
            $pastProjects = OurInitiative::where('initiative_status', 2)->where('status', 1)->orderBy('created_at', 'desc')->get();

            $this->response['data'] = [
                'currentProjects' => $currentProjects,
                'pastProjects' => $pastProjects,
            ];
            return response()->json($this->response);
        });
    }

    function initiativeDonation(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $request->validate([
                'donor_name' => 'required|string',
                'donor_email' => 'required|email',
                'company_name' => 'required|string',
                'pincode' => 'required|string',
                'city' => 'required|string',
                'house_number' => 'nullable',
                'amount' => 'required|numeric|min:0',
            ]);

            $ourinitiative = OurInitiative::find($id);
            if (!$ourinitiative) {
                throw new ApiStatusZeroException('Our Initiative not found');
            }
            $orderNumber = generateOrderNumber();

            $paymentGatewayId = $ourinitiative->default_payment_gateway_id ?? 0;

            $donation = new Orders();
            $donation->order_number = $orderNumber;
            $donation->initiative_id = $ourinitiative->id;
            $donation->donor_name = $request->donor_name;
            $donation->donor_email = $request->donor_email;
            $donation->company_name = $request->company_name;
            $donation->pincode = $request->pincode;
            $donation->city = $request->city;
            $donation->house_number = $request->house_number;
            $donation->amount = $request->amount;
            $donation->payment_status = 0;
            $donation->payment_gateway_id = $paymentGatewayId;
            $donation->save();

            $orderData = [
                'order_number' => $orderNumber,
                'amount' => $request->amount,
                'initiative_name' => $ourinitiative->title,
                'donor_name' => $request->donor_name,
                'donor_email' => $request->donor_email,
                'donor_phone' => $request->donor_phone ?? '',
            ];

            try {
                $gateway = app(PaymentGatewayFactory::class)->getGateway($paymentGatewayId);
            } catch (InvalidArgumentException $e) {
                throw new ApiStatusZeroException($e->getMessage());
            }

            $result = $gateway->createOrder($orderData, 'all');
            if (isset($result['error']) && !empty($result['error'])) {
                throw new ApiStatusZeroException($result['error']);
            }

            $donation->transaction_id = $result['transaction_id'];
            $donation->save();

            $this->response['data'] = array_merge(['order_number' => $orderNumber], $result['gateway_options']);
            return response()->json($this->response);
        });
    }

    function verifyRazorpayOrder(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'razorpay_order_id' => 'required|string',
                'razorpay_payment_id' => 'required|string',
                'razorpay_signature' => 'required|string',
            ]);

            $orders = Orders::where('transaction_id', $request->razorpay_order_id)->where('payment_status', 0)->first();

            if (!$orders) {
                throw new ApiStatusZeroException('Orders not found or already processed');
            }

            try {
                $gateway = app(PaymentGatewayFactory::class)->getGateway($orders->payment_gateway_id ?? 0);
            } catch (InvalidArgumentException $e) {
                throw new ApiStatusZeroException($e->getMessage());
            }

            $result = $gateway->verifyPayment($request);

            if (!$result['success']) {
                if (!empty($result['order'])) {
                    throw new ApiStatusZeroException('Payment failed');
                }
                throw new ApiStatusZeroException('Payment signature verification failed');
            }

            $orders = $result['order'];

            $donationNumber = generateInitiativeDonationNumber($orders->initiative_id);
            $donation = new InitiativeDonation();
            $donation->order_id = $orders->id;
            $donation->donation_number = $donationNumber;
            $donation->initiative_id = $orders->initiative_id;
            $donation->donor_name = $orders->donor_name;
            $donation->donor_email = $orders->donor_email;
            $donation->company_name = $orders->company_name;
            $donation->pincode = $orders->pincode;
            $donation->city = $orders->city;
            $donation->house_number = $orders->house_number;
            $donation->amount = $orders->amount;
            $donation->save();

            $this->response['msg'] = 'Payment verified successfully';
            $this->response['data'] = $orders;
            return response()->json($this->response);
        });
    }
}
