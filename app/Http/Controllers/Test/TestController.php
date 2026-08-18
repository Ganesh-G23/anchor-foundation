<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Frontend\DonationController;
use App\Mail\CauseDonationMail;
use App\Mail\InitiativeDonationMail;
use App\Models\AdditionalDonation;
use App\Models\CauseApplication;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Event;
use App\Models\Orders;
use App\Models\OurInitiative;
use App\Models\User;
use App\Models\Zakat;
use App\Services\DonationReceiptService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;

class TestController extends Controller
{
    public function processOrder()
    {
        // try {
        //     $donation = new DonationController();

        //     $order = Orders::find(1);

        //     return $donation->completeDonationAfterPaymentVerification($order);
        // } catch (\Exception $e) {
        //     return response()->json(['error' => $e->getMessage()], 500);
        // }
    }

    function sendEmail()
    {
        Mail::raw('This is a test email from Tinker.', function ($message) {
            $message->to('rakesh.digiinterface@gmail.com')->subject('Test Email');
        });
    }

    function manualProcessOrder()
    {
        $rpOrderId = 'hello';

        $order = Orders::where('transaction_id', $rpOrderId)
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
            $key = env('RAZORPAY_KEY');
            $secret = env('RAZORPAY_SECRET');

            $api = new Api($key, $secret);

            $payments = $api->order->fetch($order->transaction_id)->payments();

            // Get the first/latest payment
            $paymentArray = $payments->items[0];

            $paymentStatus = ($paymentArray['status'] === 'captured' || $paymentArray['status'] === 'authorized') ? 1 : 2;
            $fee = round(($paymentArray['fee'] ?? 0) / 100, 2);

            $order->payment_status = $paymentStatus;
            $order->payment_gateway_charges = $fee;
            $order->transaction_response = json_encode($paymentArray);
            $order->save();

            if ($paymentStatus === 1) {
                return $this->completeDonationAfterPaymentVerification($order);
            } else {
                return [
                    'success' => false,
                    'error' => 'Payment failed',
                    'order_id' => $order->id,
                    'transaction_response' => $paymentArray,
                ];
            }
        } catch (Exception $e) {
            Log::error('Error manual processing Razorpay payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order_id' => $order->id,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order_id' => $order->id,
                'transaction_response' => [],
            ];
        }
    }

    function completeDonationAfterPaymentVerification(Orders $order)
    {
        DB::beginTransaction();

        try {
            $donation = new Donation();

            // $donationNumber = generateUnifiedDonationNumber($order->donation_type_id, $order->donation_id);

            if ($order->donor_email) {
                $donor = Donor::where('donor_email', $order->donor_email)->first();
                if (! $donor) {
                    $donor = new Donor();
                }
                $donor->donor_name = $order->donor_name;
                $donor->donor_email = $order->donor_email;
                $donor->donor_contact = $order->donor_contact;
                $donor->save();
                $donation->donor_id = $donor->id;
            }

            // $donation->donation_number = $donationNumber;
            $donation->order_type = 1;
            $donation->donation_type_id = $order->donation_type_id;
            $donation->donation_id = $order->donation_id;
            $donation->order_id = $order->id;
            $donation->is_anonymous = $order->is_anonymous;
            $donation->donor_name = $order->donor_name;
            $donation->donor_email = $order->donor_email;
            $donation->donor_contact = $order->donor_contact;
            $donation->payment_gateway_charges = $order->payment_gateway_charges;
            $donation->panel_charges = $order->panel_charges;
            $donation->total_amount = $order->total_amount;
            $donation->donation_amount = $order->donation_amount;
            $donation->payment_method = $order->payment_method;
            $donation->payment_gateway_id = $order->payment_gateway_id;
            $donation->save();

            $donationNumber = 'CU-DR-' . str_pad($donation->id, 6, '0', STR_PAD_LEFT);
            $donation->donation_number = $donationNumber;
            $donation->save();

            if ($order->donation_type_id == 1) {
                $causeApplication = CauseApplication::find($order->donation_id);
                if ($causeApplication) {
                    $causeApplication->increment('raised_amount', $order->donation_amount);
                    if ($causeApplication->settled_amount + $causeApplication->remaining_amount < $causeApplication->amount) {
                        // $causeApplication->increment('remaining_amount', $order->donation_amount);
                        $commissionAmount = $order->donation_amount * ($causeApplication->commission_percentage / 100);
                        $paymentGatewayCharges = $order->payment_gateway_charges ?? 0;
                        $causeApplication->increment('remaining_amount', $order->donation_amount - $commissionAmount);
                    }
                    $causeApplication->increment('payment_gateway_charges', $order->payment_gateway_charges);
                    Log::info('Cause application raised amount updated', [
                        'cause_application_id' => $causeApplication->id,
                        'donation_amount' => $order->donation_amount,
                        'new_raised_amount' => $causeApplication->raised_amount,
                        'new_remaining_amount' => $causeApplication->remaining_amount,
                        'payment_gateway_charges' => $causeApplication->payment_gateway_charges,
                    ]);
                    $this->checkIsClosed($causeApplication);

                    if ($donation->donor_email) {
                        $receiptService = new DonationReceiptService();
                        $pdfResult = $receiptService->generateReceipt($donation);
                        $donorMail = new CauseDonationMail($donation, $donation->donor_email, $donation->donor_name, false);
                        if ($pdfResult['success']) {
                            $donorMail->attach($pdfResult['full_path'], [
                                'as' => 'donation-receipt.pdf',
                                'mime' => 'application/pdf',
                            ]);
                        }
                        // Mail::send($donorMail);
                        $admins = User::where('status', 1)->get();
                        foreach ($admins as $admin) {
                            // Mail::send(new CauseDonationMail($donation, $admin->email, $admin->name, true));
                        }
                    }
                }
            }

            if ($order->donation_type_id == 2) {
                $initiative = OurInitiative::find($order->donation_id);
                if ($initiative) {
                    $initiative->increment('raised_amount', $order->donation_amount);
                    $initiative->increment('remaining_amount', $order->donation_amount);
                    $initiative->increment('payment_gateway_charges', $order->payment_gateway_charges);
                    Log::info('Initiative raised amount and remaining amount updated', [
                        'initiative_id' => $initiative->id,
                        'donation_amount' => $order->donation_amount,
                        'new_raised_amount' => $initiative->raised_amount,
                        'new_remaining_amount' => $initiative->remaining_amount,
                        'payment_gateway_charges' => $initiative->payment_gateway_charges,
                    ]);

                    if ($donation->donor_email) {
                        $receiptService = new DonationReceiptService();
                        $pdfResult = $receiptService->generateReceipt($donation);
                        $donorMail = new InitiativeDonationMail($donation, $donation->donor_email, $donation->donor_name, false);
                        if ($pdfResult['success']) {
                            $donorMail->attach($pdfResult['full_path'], [
                                'as' => 'donation-receipt.pdf',
                                'mime' => 'application/pdf',
                            ]);
                        }
                        // Mail::send($donorMail);
                        $admins = User::where('status', 1)->get();
                        foreach ($admins as $admin) {
                            // Mail::send(new InitiativeDonationMail($donation, $admin->email, $admin->name, true));
                        }
                    }
                }
            }

            if ($order->donation_type_id == 4) {
                $event = Event::find($order->donation_id);
                if ($event) {
                    $event->increment('raised_amount', $order->donation_amount);
                    $event->increment('payment_gateway_charges', $order->payment_gateway_charges);
                    Log::info('Event raised amount and remaining amount updated', [
                        'event_id' => $event->id,
                        'donation_amount' => $order->donation_amount,
                        'new_raised_amount' => $event->raised_amount,
                        'payment_gateway_charges' => $event->payment_gateway_charges,
                    ]);
                }
            }

            if ($order->donation_type_id == 5) {
                $additionalDonation = AdditionalDonation::find($order->donation_id);
                if ($additionalDonation) {
                    $additionalDonation->increment('raised_amount', $order->donation_amount);
                    $additionalDonation->increment('payment_gateway_charges', $order->payment_gateway_charges);
                    Log::info('Additional donation raised amount updated', [
                        'additional_donation_id' => $additionalDonation->id,
                        'donation_amount' => $order->donation_amount,
                        'new_raised_amount' => $additionalDonation->raised_amount,
                        'payment_gateway_charges' => $additionalDonation->payment_gateway_charges,
                    ]);
                }
            }

            if ($order->donation_type_id == 6) {
                $zakat = Zakat::find($order->donation_id);
                if ($zakat) {
                    $zakat->increment('raised_amount', $order->donation_amount);
                    $zakat->increment('payment_gateway_charges', $order->payment_gateway_charges);
                    $zakat->refresh();
                    Log::info('Zakat raised amount and payment gateway charges updated', [
                        'zakat_id' => $zakat->id,
                        'donation_amount' => $order->donation_amount,
                        'new_raised_amount' => $zakat->raised_amount,
                        'payment_gateway_charges_added' => $order->payment_gateway_charges,
                        'new_payment_gateway_charges' => $zakat->payment_gateway_charges,
                    ]);
                } else {
                    Log::error('Zakat not found for donation', [
                        'order_id' => $order->id,
                        'donation_type_id' => $order->donation_type_id,
                        'donation_id' => $order->donation_id,
                    ]);
                }
            }

            DB::commit();

            $this->response['msg'] = 'Payment verified successfully';
            $this->response['data'] = [
                'order_id' => $order->id,
                'donation_id' => $donation->id,
            ];

            return response()->json($this->response);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating donation after payment verification', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order_id' => $order->id,
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'order_id' => $order?->id,
            ]);
        }
    }

    function checkIsClosed(CauseApplication $causeApplication)
    {
        // Refresh the model to get the latest raised_amount value
        $causeApplication->refresh();

        // Check if amount equals raised_amount
        if ($causeApplication->total_amount == $causeApplication->raised_amount) {
            $causeApplication->is_closed = 1;
            $causeApplication->save();
        }
    }
}
