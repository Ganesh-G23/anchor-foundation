<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Orders;
use App\Models\Donor;
use App\Models\Zakat;
use App\Models\CauseApplication;
use App\Models\OurInitiative;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Event;
use App\Models\DonationType;
use App\Mail\CauseDonationMail;
use App\Mail\InitiativeDonationMail;
use App\Models\AdditionalDonation;
use App\Models\User;
use App\Services\DonationReceiptService;

class DonationController extends Controller
{
    public function donationList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = max(1, (int) $request->input('page', 1));
            $donation_id = $request->input('donation_id');
            $donor_id = $request->input('donor_id');
            $donation_type_id = $request->input('donation_type_id');
            $order_type = $request->input('order_type');
            $search = $request->input('search', '');
            $status = $request->input('status');
            $perPage = max(50, (int) $request->input('per_page', 12));
            $offset = ($page - 1) * $perPage;

            // Conditionally load relationships based on donation_type_id
            $relationships = ['causeApplication', 'donor', 'order', 'initiative', 'event', 'donationCampaign'];

            if (!$donation_type_id || $donation_type_id == 5) {
                $relationships[] = 'donationCampaign';
            }

            if ($donation_type_id == 1) {
                $relationships[] = 'causeApplication';
            }

            $query = Donation::with($relationships)
                ->select(['id', 'donation_number', 'order_type', 'donation_type_id', 'donation_id', 'order_id', 'donor_id', 'donor_name', 'donor_email', 'donor_contact', 'donation_amount', 'total_amount', 'is_anonymous', 'created_at'])
                    // ->where('donation_type_id', $donation_type_id)
                    // ->where('donation_id', $donation_id)
                ->orderBy('created_at', 'desc');

            // Filter by donation_type_id (1=causes, 2=initiatives)
            if ($donation_type_id) {
                $query->where('donation_type_id', $donation_type_id);
            }

            if ($donor_id) {
                $query->where('donor_id', $donor_id);
            }

            // Filter by order_type (1=online, 2=offline)
            if ($order_type) {
                $query->where('order_type', $order_type);
            }

            // Filter by specific donation_id (cause or initiative ID)
            if ($donation_id) {
                $query->where('donation_id', $donation_id);
            }

            // Search functionality
            if ($search) {
                $query->where(function ($q) use ($search, $donation_type_id) {
                    // Search in donor fields
                    $q->where('donor_name', 'like', '%' . $search . '%')
                        ->orWhere('donor_email', 'like', '%' . $search . '%')
                        ->orWhere('donor_contact', 'like', '%' . $search . '%')
                        ->orWhere('donation_number', 'like', '%' . $search . '%');

                    // Search in causes (when donation_type_id is 1 or not specified)
                    if (!$donation_type_id || $donation_type_id == 1) {
                        $q->orWhereHas('causeApplication', function ($subQuery) use ($search) {
                            $subQuery->where('name', 'like', '%' . $search . '%')->orWhere('description', 'like', '%' . $search . '%');
                        });
                    }

                    // Search in initiatives (when donation_type_id is 2 or not specified)
                    if (!$donation_type_id || $donation_type_id == 2) {
                        $q->orWhereHas('initiative', function ($subQuery) use ($search) {
                            $subQuery
                                ->where('title', 'like', '%' . $search . '%')
                                ->orWhere('short_description', 'like', '%' . $search . '%')
                                ->orWhere('long_description', 'like', '%' . $search . '%');
                        });
                    }

                    // Search in events (when donation_type_id is 4 or not specified)
                    if (!$donation_type_id || $donation_type_id == 4) {
                        $q->orWhereHas('event', function ($subQuery) use ($search) {
                            $subQuery->where('title', 'like', '%' . $search . '%')->orWhere('description', 'like', '%' . $search . '%');
                        });
                    }

                    // Search in donation campaigns (when donation_type_id is 5 or not specified)
                    if (!$donation_type_id || $donation_type_id == 5) {
                        $q->orWhereHas('donationCampaign', function ($subQuery) use ($search) {
                            $subQuery->where('title', 'like', '%' . $search . '%')->orWhere('description', 'like', '%' . $search . '%');
                        });
                    }
                });
            }

            // Filter by status (only for causes)
            if ($request->filled('status') && (!$donation_type_id || $donation_type_id == 1)) {
                $query->whereHas('causeApplication', function ($q) use ($status) {
                    $q->where('cause_application_status_id', $status);
                });
            }

            $numRows = $query->count();

            $totalPages = ceil($numRows / $perPage);
            $totalAmount = $query->sum('total_amount');
            $donationCount = $query->count();

            $donations = $query->offset($offset)->limit($perPage)->get();

            // Clean up relationships based on donation_type_id
            $donations->each(function ($donation) {
                if ($donation->donation_type_id == 1) {
                    $donation->unsetRelation('initiative');
                    $donation->unsetRelation('event');
                    $donation->unsetRelation('donationCampaign');
                } elseif ($donation->donation_type_id == 5) {
                    $donation->unsetRelation('initiative');
                    $donation->unsetRelation('event');
                }
            });

            $stack = [
                'total_amount' => $totalAmount,
                'donation_count' => $donationCount,
            ];
            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'stack' => $stack,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $donations,
                'donation_id' => $donation_id,
                'donation_type_id' => $donation_type_id,
                'order_type' => $order_type,
                'search' => $search,
                'status' => $status,
                'stack' => [
                    'total_amount' => $totalAmount,
                    'donation_count' => $donationCount,
                ],
            ];

            $this->response['data'] = $data;

            return response()->json($this->response);
        });
    }

    public function getDonation(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $donation = Donation::with(['causeApplication', 'initiative', 'donor', 'order', 'donationCampaign', 'event'])->find($id);

            if (!$donation) {
                throw new ApiStatusZeroException('Donation not found');
            }

            $this->response['data'] = $donation;
            return response()->json($this->response);
        });
    }

    public function addDonation(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            // Validation rules
            $rules = [
                'donation_type_id' => 'required|in:1,2,3,4,5,6,7',
                'donation_id' => 'required|integer',
                'is_anonymous' => 'required|boolean',
                'donor_name' => 'nullable|string|max:255',
                'donor_email' => 'required|email|max:255',
                'donor_contact' => 'nullable|string|max:255',
                'donor_comment' => 'nullable|string',
                'donation_amount' => 'required|numeric|min:0',
            ];

            // Dynamic validation for donation_id based on donation_type_id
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
            $zakat = null;
          
            if ($donationType == 1) {
                $cause = CauseApplication::find($donationId);
                if (!$cause) {
                    throw new ApiStatusZeroException('Cause not found');
                }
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
                $additionalDonation = AdditionalDonation::find($donationId);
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
            $donationAmount = $request->input('donation_amount');

            // Validate donation amount doesn't exceed cause required amount (for causes only)
            // if (($donationType == 1 && $cause && $donationAmount > $cause->total_amount) || ($donationType == 1 && $cause && $donationAmount > $cause->total_amount - $cause->raised_amount)) {
            //     throw new ApiStatusZeroException('Donation amount cannot exceed the required amount for this cause. Remaining amount: ' . ($cause->total_amount - $cause->raised_amount));
            // }

            // if($donationType == 1 && $donationAmount > $cause->amount) {
            //     throw new ApiStatusZeroException('Donation amount cannot exceed the required amount for this cause');
            // }

            if ($donationType == 1 && $cause) {

                $remainingAmount = $cause->amount - $cause->raised_amount;

                if ($donationAmount > $remainingAmount) {
                    throw new ApiStatusZeroException(
                        'Donation amount cannot exceed the remaining amount. Remaining amount: ' . $remainingAmount
                    );
                }
            }

            $paymentGatewayId = $request->input('payment_gateway_id');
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

            // Calculate charges (for causes only)
            $paymentGatewayCharges = 0;
            $panelCharges = 0;

            $totalAmount = $donationAmount;

            if ($donationType == 1 && $cause) {
                $paymentGatewayCharges = $cause->payment_gateway_charges ?? 0; // percentage
                $panelCharges = $cause->panel_charges ?? 0; //percentage
                $paymentGatewayCharges = $donationAmount * ($paymentGatewayCharges / 100);
                $panelCharges = $donationAmount * ($panelCharges / 100);
                $totalAmount = $donationAmount - $paymentGatewayCharges - $panelCharges;
            }

            // Use database transaction
            DB::beginTransaction();

            try {
                // 1. Create Order record
                $orderNumber = generateOrderNumber();
                $order = new Orders();
                $order->order_number = $orderNumber;
                $order->order_type = 2; // offline
                $order->donation_type_id = $donationType;
                $order->donation_id = $donationId;
                $order->is_anonymous = $request->input('is_anonymous');
                $order->donor_name = $request->input('donor_name');
                $order->donor_email = $request->input('donor_email');
                $order->donor_contact = $request->input('donor_contact');
                $order->comment = $request->input('donor_comment');
                $order->payment_gateway_charges = $paymentGatewayCharges;
                $order->panel_charges = $panelCharges;
                $order->total_amount = $totalAmount;
                $order->donation_amount = $donationAmount;
                $order->payment_status = 1; // success for offline
                $order->payment_gateway_id = $paymentGatewayId;
                $order->save();

                // 2. Generate donation number
                $donationNumber = generateUnifiedDonationNumber($donationType, $donationId);

                // 3. Create/Update Donor record
                $donor = Donor::where('donor_email', $request->input('donor_email'))->first();

                if (!$donor) {
                    $donor = new Donor();
                }

                $donor->donor_name = $request->input('donor_name');
                $donor->donor_email = $request->input('donor_email');
                $donor->donor_contact = $request->input('donor_contact');
                $donor->save();

                // 4. Create Donation record
                $donation = new Donation();
                $donation->donation_number = $donationNumber;
                $donation->order_type = 2; // offline
                $donation->donation_type_id = $donationType;
                $donation->donation_id = $donationId;
                $donation->order_id = $order->id;
                $donation->donor_id = $donor->id;
                $donation->is_anonymous = $request->input('is_anonymous');
                $donation->donor_name = $request->input('donor_name');
                $donation->donor_email = $request->input('donor_email');
                $donation->donor_contact = $request->input('donor_contact');
                $donation->comment = $request->input('donor_comment');
                $donation->payment_gateway_charges = $paymentGatewayCharges;
                $donation->panel_charges = $panelCharges;
                $donation->total_amount = $totalAmount;
                $donation->donation_amount = $donationAmount;
                $donation->payment_gateway_id = $paymentGatewayId;
                $donation->save();

                // 5. Update raised_amount (causes only)
                if ($donationType == 1) {
                    $cause = CauseApplication::find($donationId);
                    if ($cause) {
                        $cause->increment('raised_amount', $donationAmount);
                        // Only increment remaining_amount if settled_amount + remaining_amount < amount
                        // if ($cause->settled_amount + $cause->remaining_amount < $cause->amount) {
                        //     $cause->increment('remaining_amount', $donationAmount);
                        // }
                        // $cause->increment('payment_gateway_charges', $paymentGatewayCharges);
                        Log::info('Cause application raised amount updated', [
                            'cause_application_id' => $cause->id,
                            'donation_amount' => $donationAmount,
                            'new_raised_amount' => $cause->raised_amount,
                            'new_remaining_amount' => $cause->remaining_amount,
                            'settled_amount' => $cause->settled_amount,
                            'payment_gateway_charges' => $cause->payment_gateway_charges,
                        ]);

                        // Check if cause should be closed
                        // $this->checkIsClosed($cause);

                        if ($cause->raised_amount == $cause->amount) {
                            $cause->is_closed = 1;
                            $cause->is_completed = 1;
                            $cause->save();
                        }
                        Log::info('Cause application closed', [
                            'cause_application_id' => $cause->id,
                            'amount' => $cause->amount,
                            'raised_amount' => $cause->raised_amount,
                        ]);

                        // Generate PDF receipt
                        $receiptService = new DonationReceiptService();
                        $pdfResult = $receiptService->generateReceipt($donation);

                        // Send donation email to donor with PDF attachment
                        if ($donation->donor_email) {
                            $donorMail = new CauseDonationMail($donation, $donation->donor_email, $donation->donor_name, false);

                            if ($pdfResult['success']) {
                                $donorMail->attach(
                                    $pdfResult[
                                        'full_path'
                                    ],
                                    [
                                        'as' => 'donation-receipt.pdf',
                                        'mime' => 'application/pdf',
                                    ],
                                );
                            }

                            Mail::send($donorMail);
                        }

                        // Send donation email to admins
                        $admins = User::where('status', 1)->get();
                        foreach ($admins as $admin) {
                            // Mail::send(new CauseDonationMail($donation, $admin->email, $admin->name, true));
                        }
                    }
                }

                // 6. Update raised_amount and remaining_amount (initiatives only)
                if ($donationType == 2) {
                    $initiative = OurInitiative::find($donationId);
                    if ($initiative) {
                        // Use donation_amount for initiatives
                        $initiative->increment('raised_amount', $donationAmount);
                        $initiative->increment('remaining_amount', $donationAmount);
                        $initiative->increment('payment_gateway_charges', $paymentGatewayCharges);
                        Log::info('Initiative raised amount and remaining amount updated', [
                            'initiative_id' => $initiative->id,
                            'donation_amount' => $donationAmount,
                            'new_raised_amount' => $initiative->raised_amount,
                            'new_remaining_amount' => $initiative->remaining_amount,
                            'payment_gateway_charges' => $initiative->payment_gateway_charges,
                        ]);

                        // Generate PDF receipt
                        $receiptService = new DonationReceiptService();
                        $pdfResult = $receiptService->generateReceipt($donation);

                        // Send donation email to donor with PDF attachment
                        if ($donation->donor_email) {
                            $donorMail = new InitiativeDonationMail($donation, $donation->donor_email, $donation->donor_name, false);

                            if ($pdfResult['success']) {
                                $donorMail->attach($pdfResult['full_path'], [
                                    'as' => 'donation-receipt.pdf',
                                    'mime' => 'application/pdf',
                                ]);
                            }

                            Mail::send($donorMail);
                        }

                        // Send donation email to admins
                        $admins = User::where('status', 1)->get();
                        foreach ($admins as $admin) {
                            Mail::send(new InitiativeDonationMail($donation, $admin->email, $admin->name, true));
                        }
                    }
                }

                if ($order->donation_type_id == 4) {
                    $event = Event::find($order->donation_id);
                    if ($event) {
                        $event->increment('raised_amount', $order->donation_amount);
                        $event->increment('payment_gateway_charges', $paymentGatewayCharges);
                        Log::info('Event raised amount and remaining amount updated', [
                            'event_id' => $event->id,
                            'donation_amount' => $order->donation_amount,
                            'new_raised_amount' => $event->raised_amount,
                        ]);
                    }
                }

                if ($order->donation_type_id == 5) {
                    $additionalDonation = AdditionalDonation::find($order->donation_id);
                    if ($additionalDonation) {
                        $additionalDonation->increment('raised_amount', $order->donation_amount);
                        $additionalDonation->increment('payment_gateway_charges', $paymentGatewayCharges);
                    }
                    Log::info('Additional donation raised amount updated', [
                        'additional_donation_id' => $additionalDonation->id,
                        'donation_amount' => $order->donation_amount,
                        'new_raised_amount' => $additionalDonation->raised_amount,
                    ]);
                }

                if ($order->donation_type_id == 6) {
                    $zakat = Zakat::find($order->donation_id);
                    if ($zakat) {
                        $zakat->increment('raised_amount', $order->donation_amount);
                        $zakat->increment('payment_gateway_charges', $paymentGatewayCharges);
                    }
                    Log::info('Zakat raised amount and remaining amount updated', [
                        'zakat_id' => $zakat->id,
                        'donation_amount' => $order->donation_amount,
                        'raised_amount' => $zakat->raised_amount,
                        'payment_gateway_charges' => $zakat->payment_gateway_charges,
                    ]);
                }

                DB::commit();

                $this->response['msg'] = 'Donation added successfully';
                $this->response['data'] = [
                    'order' => $order,
                    'donation' => $donation,
                    'donor' => $donor,
                ];

                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error adding offline donation', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                throw new ApiStatusZeroException('Failed to add donation: ' . $e->getMessage());
            }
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
        if ($causeApplication->total_amount == $causeApplication->raised_amount) {
            $causeApplication->is_closed = 1;
            $causeApplication->save();

            Log::info('Cause application closed', [
                'cause_application_id' => $causeApplication->id,
                'amount' => $causeApplication->total_amount,
                'raised_amount' => $causeApplication->raised_amount,
            ]);
        }
    }
}
