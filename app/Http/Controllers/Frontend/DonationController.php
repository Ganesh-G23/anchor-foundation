<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\CauseApplication;
use App\Models\CauseApplicationStatus;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\ContactDetails;
use App\Models\DonationType;
use App\Models\OurInitiative;
use App\Models\PaymentGateways;
use App\Models\ZakatRates;
use App\Models\Orders;
use App\Models\Zakat;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\AdditionalDonation;
use App\Mail\CauseDonationMail;
use App\Services\PaymentGateway\PaymentGatewayFactory;
use InvalidArgumentException;
use App\Mail\InitiativeDonationMail;
use App\Models\Event;
use App\Models\User;
use App\Services\DonationReceiptService;

class DonationController extends Controller
{
    public function initiateDonation(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            // Validation rules
            $rules = [
                'donation_type_id' => 'required|in:1,2,3,4,5,6,7',
                'donation_id' => 'required',
                'is_anonymous' => 'required|boolean',
                'donor_name' => 'nullable|string|max:255',
                'donor_email' => 'nullable|email|max:255',
                'donor_contact' => 'nullable|string|max:255',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'required|in:all,upi',
            ];

            // Dynamic validation for donation_id based on donation_type
            $donationType = $request->input('donation_type_id');
            if ($donationType == 1) {
                $rules['donation_id'] .= '|exists:cause_applications,id';
            } elseif ($donationType == 2) {
                $rules['donation_id'] .= '|exists:our_initiatives,id';
            } elseif ($donationType == 4) {
                $rules['donation_id'] .= '|exists:events,id';
            } elseif ($donationType == 5) {
                $rules['donation_id'] .= '|exists:additional_donations,id';
            } elseif ($donationType == 6) {
                $rules['donation_id'] .= '|exists:zakats,id';
            }

            $request->validate($rules);

            // Validate donation_id exists in appropriate table
            $donationId = $request->input('donation_id');
            $cause = null;
            $initiative = null;
            $event = null;
            $additionalDonation = null;

            if ($donationType == 1) {
                // $cause = CauseApplication::where('cause_application_status_id', CauseApplicationStatus::APPROVED)->find($donationId);
                $cause = CauseApplication::find($donationId);
                if (!$cause) {
                    throw new ApiStatusZeroException('Cause not found');
                }

                if ($cause->is_closed == 1) {
                    throw new ApiStatusZeroException('Donation window for this cause has ended. You cannot donate.');
                }

                if ($cause->is_completed == 1) {
                    throw new ApiStatusZeroException('This cause has already been completed. You cannot donate.');
                }

                // if ($cause->is_utilized == 1) {
                //     throw new ApiStatusZeroException('This cause has already been completed. You cannot donate.');
                // }

                // if ($cause->published_to_impact == 1) {
                //     throw new ApiStatusZeroException('This cause has already been published to impact. You cannot donate.');
                // }
            } elseif ($donationType == 2) {
                $initiative = OurInitiative::find($donationId);
                if (!$initiative) {
                    throw new ApiStatusZeroException('Initiative not found');
                }
            } elseif ($donationType == 4) {
                $event = Event::find($donationId);
                if (!$event) {
                    throw new ApiStatusZeroException('Event not found');
                }
            } elseif ($donationType == 5) {
                $additionalDonation = AdditionalDonation::where('status', 1)->find($donationId);
                if (!$additionalDonation) {
                    throw new ApiStatusZeroException('Additional donation not found');
                }
            } elseif ($donationType == 6) {
                $zakat = Zakat::find($donationId);
                if (!$zakat) {
                    throw new ApiStatusZeroException('Zakat not found');
                }
            }
            // Get donation amount from request
            $donationAmount = $request->input('amount');

            // Validate donation amount doesn't exceed cause required amount (for causes only)
            // if($donationType == 1 && $donationAmount > $cause->amount) {
            //     throw new ApiStatusZeroException('Donation amount cannot exceed the required amount for this cause');
            // }
            if (($donationType == 1 && $cause && $donationAmount > $cause->amount) || ($donationType == 1 && $cause && $donationAmount > $cause->amount - $cause->raised_amount)) {
                throw new ApiStatusZeroException('Donation amount cannot exceed the required amount for this cause. Remaining amount: ' . ($cause->amount - $cause->raised_amount));
            }

            // Get payment_gateway_id from request, or use default_payment_gateway_id from entity if null
            $paymentGatewayId = $request->input('payment_gateway_id') ?? null;
            if ($paymentGatewayId === null) {
                if ($donationType == 1 && $cause) {
                    $paymentGatewayId = $cause->default_payment_gateway_id ?? 0;
                } elseif ($donationType == 2 && $initiative) {
                    $paymentGatewayId = $initiative->default_payment_gateway_id ?? 0;
                } elseif ($donationType == 4 && $event) {
                    $paymentGatewayId = $event->default_payment_gateway_id ?? 0;
                } elseif ($donationType == 5 && $additionalDonation) {
                    $paymentGatewayId = $additionalDonation->default_payment_gateway_id ?? 0;
                }elseif($donationType == 6) {
                    $paymentGatewayId = DonationType::where('id', $donationType)->first()->default_payment_gateway_id ?? 0;
                }
            }

            // Set charges (for record keeping only, not added to amount)
            $paymentGatewayCharges = 0;
            $panelCharges = 0;

            $totalAmount = $donationAmount;

            // if ($donationType == 1 && $cause) {
            //     $paymentGatewayCharges = $cause->payment_gateway_charges ?? 0; // percentage
            //     $panelCharges = $cause->panel_charges ?? 0; //percentage
            //     $paymentGatewayCharges = $donationAmount * ($paymentGatewayCharges / 100);
            //     $panelCharges = $donationAmount * ($panelCharges / 100);
            //     $totalAmount = $donationAmount - $paymentGatewayCharges - $panelCharges;
            // }

            // Generate order number
            $orderNumber = generateOrderNumber();

            // Create Order record
            $order = new Orders();
            $order->order_number = $orderNumber;
            $order->order_type = 1; // online
            $order->donation_type_id = $donationType;
            $order->donation_id = $donationId;
            $order->is_anonymous = $request->input('is_anonymous');
            $order->donor_name = $request->input('donor_name');
            $order->donor_email = $request->input('donor_email');
            $order->donor_contact = $request->input('donor_contact');
            $order->payment_gateway_charges = 0;
            $order->panel_charges = 0;
            $order->total_amount = $donationAmount;
            $order->donation_amount = $donationAmount;
            $order->payment_status = 0; // pending
            $order->payment_gateway_id = $paymentGatewayId;
            $order->save();

            // Prepare order data for payment gateway
            $orderData = [
                'order_number' => $orderNumber,
                'amount' => $donationAmount,
                'donor_name' => $request->input('donor_name'),
                'donor_email' => $request->input('donor_email'),
                'donor_phone' => $request->input('donor_contact'),
            ];

            // Add name based on donation type
            if ($donationType == 1 && $cause) {
                $orderData['cause_application_name'] = $cause->name;
            } elseif ($donationType == 2 && $initiative) {
                $orderData['initiative_name'] = $initiative->title;
            } elseif ($donationType == 4 && $event) {
                $orderData['event_name'] = $event->title;
            } elseif ($donationType == 5 && $additionalDonation) {
                $orderData['additional_donation_name'] = $additionalDonation->title;
            }

            try {
                $gateway = app(PaymentGatewayFactory::class)->getGateway($paymentGatewayId);
            } catch (InvalidArgumentException $e) {
                throw new ApiStatusZeroException($e->getMessage());
            }

            // Get gateway information
            if ($paymentGatewayId === 0 || $paymentGatewayId === null) {
                $gatewayModel = PaymentGateways::where('status', 1)->first();
            } else {
                $gatewayModel = PaymentGateways::find($paymentGatewayId);
            }
            $gatewayType = $gatewayModel ? strtolower($gatewayModel->name) : null;

            $result = $gateway->createOrder($orderData, $request->input('payment_method'));
            if (isset($result['error']) && ! empty($result['error'])) {
                throw new ApiStatusZeroException($result['error']);
            }

            $paymentMethod = $request->input('payment_method');
            $order->transaction_id = $result['transaction_id'];
            $order->payment_method = $paymentMethod;
            $order->save();

            // Prepare response data based on gateway ID
            $responseData = [
                'order_number' => $orderNumber,
                ...$result
            ];

            // dd($responseData);

            // if ($paymentGatewayId == 1) {
            //     // Razorpay - pass gateway_options with razorpay_options nested
            //     if (isset($result['gateway_options'])) {
            //         $responseData['gateway_options'] = $result['gateway_options'];
            //     }
            // } elseif ($paymentGatewayId == 2) {
            //     // Cashfree - pass gateway_options with cashfree_options nested
            //     if (isset($result['gateway_options'])) {
            //         $responseData['gateway_options'] = $result['gateway_options'];
            //     }
            // } else {
            //     // Other gateways - pass gateway_options as is
            //     if (isset($result['gateway_options'])) {
            //         $responseData['gateway_options'] = $result['gateway_options'];
            //     }
            // }

            $this->response['data'] = $responseData;
            return response()->json($this->response);
        });
    }

    public function verifyRazorpayOrder(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'razorpay_order_id' => 'required|string',
                'razorpay_payment_id' => 'required|string',
                'razorpay_signature' => 'required|string',
            ]);

            $order = Orders::where('transaction_id', $request->razorpay_order_id)
                ->where('payment_status', 0)
                ->first();

            if (! $order) {
                throw new ApiStatusZeroException('Order not found or already processed');
            }

            try {
                $gateway = app(PaymentGatewayFactory::class)->getGateway($order->payment_gateway_id ?? 0);
            } catch (InvalidArgumentException $e) {
                throw new ApiStatusZeroException($e->getMessage());
            }

            $result = $gateway->verifyPayment($request);

            if (! $result['success']) {
                if (! empty($result['order'])) {
                    throw new ApiStatusZeroException('Payment failed');
                }
                throw new ApiStatusZeroException('Payment signature verification failed');
            }

            $order = $result['order'];

            return $this->completeDonationAfterPaymentVerification($order);
        });
    }

    /**
     * Verify Cashfree payment. Expects order_id (Cashfree cf_order_id) in request.
     */
    public function verifyCashfreeOrder(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'order_id' => 'required|string',
            ]);

            $order = Orders::where('transaction_id', $request->order_id)
                ->first();

            if (! $order) {
                throw new ApiStatusZeroException('Payment not found or already processed');
            }

            if ($order->payment_status == 1) {
                throw new ApiStatusZeroException('Payment already processed');
            }

            try {
                $gateway = app(PaymentGatewayFactory::class)->getGateway($order->payment_gateway_id ?? 0);
            } catch (InvalidArgumentException $e) {
                throw new ApiStatusZeroException($e->getMessage());
            }

            $result = $gateway->verifyPayment($request);

            if (! $result['success']) {
                if (! empty($result['order'])) {
                    throw new ApiStatusZeroException('Payment failed');
                }
                throw new ApiStatusZeroException('Payment verification failed');
            }

            $order = $result['order'];

            return $this->completeDonationAfterPaymentVerification($order);
        });
    }

    /**
     * Create donation record and update entity raised amounts after payment verification.
     *
     * @param  \App\Models\Orders  $order  Verified order (payment_status, payment_gateway_charges already set by gateway)
     * @return \Illuminate\Http\JsonResponse
     */
    private function completeDonationAfterPaymentVerification(Orders $order)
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
            $donation->total_amount = $order->donation_amount;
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
                        Mail::send($donorMail);
                        $admins = User::where('status', 1)->get();
                        foreach ($admins as $admin) {
                            Mail::send(new CauseDonationMail($donation, $admin->email, $admin->name, true));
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
                        Mail::send($donorMail);
                        $admins = User::where('status', 1)->get();
                        foreach ($admins as $admin) {
                            Mail::send(new InitiativeDonationMail($donation, $admin->email, $admin->name, true));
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
            throw new ApiStatusZeroException('Failed to create donation: ' . $e->getMessage());
        }
    }

    public function getDonation(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $donation = Donation::select('id', 'donation_number', 'donor_id', 'donation_type_id', 'donation_id', 'order_id', 'total_amount', 'donation_amount', 'payment_method', 'donor_name', 'donor_email', 'donor_contact')
                ->with([
                    'causeApplication' => function ($query) {
                        $query->select('id', 'name', 'entity_registration_id', 'amount');
                        $query->with('entityRegistration:id,name,organization_name');
                    },
                    'donor' => function ($query) {
                        $query->select('id', 'donor_name', 'donor_email', 'donor_contact');
                    },
                    'order' => function ($query) {
                        $query->select('id', 'order_number', 'transaction_id');
                    },
                    'initiative' => function ($query) {
                        $query->select('id', 'title');
                    },
                    'event' => function ($query) {
                        $query->select('id', 'title');
                    },
                    'donationCampaign' => function ($query) {
                        $query->select('id', 'title');
                    },
                ])
                ->find($id);
            $contact = ContactDetails::find(1);
            $donation->contact_details = $contact;
            $donation->amount_in_words = numberToWords(intval($donation->donation_amount));
            
            if (!$donation) {
                throw new ApiStatusZeroException('Donation not found');
            }
            $this->response['data'] = [
                'donation' => $donation,
                'contact_details' => $contact,
            ];
            return response()->json($this->response);
        });
    }

    /**
     * Check if cause application should be closed
     * If amount equals raised_amount, set is_closed to 1
     *
     * @param CauseApplication $causeApplication
     * @return void
     */
    private function checkIsClosed(CauseApplication $causeApplication)
    {
        // Refresh the model to get the latest raised_amount value
        $causeApplication->refresh();

        // Check if amount equals raised_amount
        if ($causeApplication->amount == $causeApplication->raised_amount) {
            $causeApplication->is_closed = 1;
            $causeApplication->save();

            Log::info('Cause application closed', [
                'cause_application_id' => $causeApplication->id,
                'amount' => $causeApplication->amount,
                'raised_amount' => $causeApplication->raised_amount,
            ]);
        }
    }
}
