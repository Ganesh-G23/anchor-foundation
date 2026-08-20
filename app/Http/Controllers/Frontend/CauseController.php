<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\CauseApplication;
use App\Models\CauseApplicationStatus;
use App\Models\Donation;
use App\Models\Orders;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use App\Mail\CauseDonationMail;
use App\Models\User;
use App\Services\DonationReceiptService;

class CauseController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $categorySlug = $request->input('category_slug', '');
            $categoryId = (int) $request->input('category_id', 0);
            $nearestFirst = $request->input('nearest_first', 0);
            $latitude = $request->input('latitude', 0);
            $longitude = $request->input('longitude', 0);

            $query = CauseApplication::distanceFrom($latitude, $longitude)
                ->with('causeApplicationCategories.causeCategory')
                ->where('status', 1)
                ->selectRaw(
                    'id, slug, name, description, short_description, raised_amount, entity_registration_id,
                 photos, primary_image, deadline, latitude, video, amount, total_amount, longitude,
                 cause_application_status_id, is_closed, is_completed, is_utilized, status, created_at',
                );
                // ->whereDate('deadline', '>=', now())
                // ->where('is_closed', 0)
                // ->where('is_completed', 0)
                // ->where('is_utilized', 0)

            

            if ($categorySlug) {
                $query->whereHas('causeApplicationCategories.causeCategory', function ($query) use ($categorySlug) {
                    $query->where('slug', $categorySlug);
                });
            } elseif ($categoryId > 0) {
                $query->whereHas('causeApplicationCategories', function ($query) use ($categoryId) {
                    $query->where('cause_category_id', $categoryId);
                });
            }

            if ($nearestFirst) {
                $query->orderBy('distance', 'asc');
            } else {
                $query->orderBy('created_at', 'desc');
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'category_slug' => $categorySlug,
                'page' => $page,
                'per_page' => $perPage,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $cause = CauseApplication::select('id', 'name','video' ,'slug', 'description', 'primary_image', 'raised_amount', 'photos', 'short_description', 'deadline', 'latitude', 'qr_image_url', 'longitude', 'cause_application_status_id', 'amount', 'total_amount', 'entity_registration_id', 'approved_at', 'is_closed', 'is_completed', 'is_utilized', 'status')
                ->withCount('donations')
                ->with([
                    'causeApplicationCategories:cause_application_id,cause_category_id',
                    'causeApplicationCategories.causeCategory:id,name,slug,description',
                    'marketingexpenses',
                ])
                ->where('slug', $slug)
                ->where('status', 1)
                ->first();

            if (!$cause) {
                throw new ApiStatusZeroException('Cause not found');
            }

            $this->response['data'] = $cause;
            return response()->json($this->response);
        });
    }
    function initiateDonation(Request $request, $id)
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

            $cause = CauseApplication::where('cause_application_status_id', CauseApplicationStatus::APPROVED)->find($id);
            if (!$cause) {
                throw new ApiStatusZeroException('Cause not found');
            }

            $orderNumber = generateOrderNumber();

            $donation = new Orders();
            $donation->order_number = $orderNumber;
            $donation->cause_application_id = $cause->id;
            $donation->donor_name = $request->donor_name;
            $donation->donor_email = $request->donor_email;
            $donation->company_name = $request->company_name;
            $donation->pincode = $request->pincode;
            $donation->city = $request->city;
            $donation->house_number = $request->house_number;
            $donation->amount = $request->amount;
            $donation->save();

            $orderData = [
                'order_number' => $orderNumber,
                'amount' => $request->amount,
                'cause_application_name' => $cause->name,
                'donor_name' => $request->donor_name,
                'donor_email' => $request->donor_email,
                'donor_phone' => $request->donor_phone,
            ];

            $razorpayOrder = $this->initiateRazorpayOrder($orderData);
            if (isset($razorpayOrder['error']) && !empty($razorpayOrder['error'])) {
                throw new ApiStatusZeroException($razorpayOrder['error']);
            }

            $donation->transaction_id = $razorpayOrder['razorpay_options']['order_id'];
            $donation->save();

            $this->response['data'] = $razorpayOrder;
            return response()->json($this->response);
        });
    }

    function initiateRazorpayOrder($order)
    {
        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $razorpayOrder = $api->order->create([
                'receipt' => 'donation_' . $order['order_number'],
                'amount' => $order['amount'] * 100,
                'currency' => 'INR',
            ]);

            if (isset($razorpayOrder['error']) && !empty($razorpayOrder['error'])) {
                return ['error' => $razorpayOrder['error']['description']];
            }

            $data = [
                'order_number' => $order['order_number'],
                'razorpay_options' => [
                    'key' => env('RAZORPAY_KEY'),
                    'description' => 'Order - ' . $order['order_number'] . '. Donation for ' . $order['cause_application_name'],
                    'image' => 'https://img.freepik.com/free-vector/bird-colorful-logo-gradient-vector_343694-1365.jpg',
                    'currency' => 'INR',
                    'amount' => $razorpayOrder['amount'],
                    'name' => env('APP_NAME'),
                    'order_id' => $razorpayOrder['id'],
                    'prefill' => [
                        'email' => $order['donor_email'],
                        'contact' => $order['donor_phone'],
                        'name' => $order['donor_name'],
                    ],
                    'theme' => [
                        'color' => '#53ff03',
                    ],
                ],
            ];

            return $data;
        } catch (Exception $e) {
            Log::error('Exception in CauseController/initiateRazorpayOrder: ' . $e->getMessage());
            return ['error' => 'Something went wrong while initiating Razorpay order!'];
        }
    }

    function verifyRazorpayOrder(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'razorpay_order_id' => 'required|string',
                'razorpay_payment_id' => 'required|string',
                'razorpay_signature' => 'required|string',
            ]);

            try {
                $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

                // Find donation by transaction_id (which stores the Razorpay order_id)
                $orders = Orders::where('transaction_id', $request->razorpay_order_id)->where('payment_status', 'pending')->first();

                if (!$orders) {
                    throw new ApiStatusZeroException('Orders not found or already processed');
                }

                // Verify payment signature
                $attributes = [
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature,
                ];

                $api->utility->verifyPaymentSignature($attributes);

                // Fetch payment details from Razorpay
                $payment = $api->payment->fetch($request->razorpay_payment_id);

                // Determine payment status
                $paymentStatus = 'failed';
                if ($payment['status'] === 'captured' || $payment['status'] === 'authorized') {
                    $paymentStatus = 'success';
                } elseif ($payment['status'] === 'failed') {
                    $paymentStatus = 'failed';
                }

                // Update donation record
                $orders->payment_status = $paymentStatus;
                $orders->transaction_response = json_encode($payment);
                $orders->save();

                $donationNumber = generateDonationNumber($orders->cause_application_id);
                if ($paymentStatus == 'success') {
                    $donation = new Donation();
                    $donation->order_id = $orders->id;
                    $donation->donation_number = $donationNumber;
                    $donation->cause_application_id = $orders->cause_application_id;
                    $donation->donor_name = $orders->donor_name;
                    $donation->donor_email = $orders->donor_email;
                    $donation->company_name = $orders->company_name;
                    $donation->pincode = $orders->pincode;
                    $donation->city = $orders->city;
                    $donation->house_number = $orders->house_number;
                    $donation->amount = $orders->amount;
                    $donation->donation_type = 'online';
                    $donation->save();
                }

                if ($paymentStatus != 'success') {
                    throw new ApiStatusZeroException('Payment failed');
                }

                // If payment is successful, update cause application raised amount
                $causeApplication = CauseApplication::find($donation->cause_application_id);
                if ($causeApplication) {
                    $causeApplication->increment('raised_amount', $donation->amount);
                    Log::info('Cause application raised amount updated', [
                        'cause_application_id' => $causeApplication->id,
                        'donation_amount' => $donation->amount,
                        'new_raised_amount' => $causeApplication->raised_amount,
                    ]);

                    // Generate PDF receipt
                    $receiptService = new DonationReceiptService();
                    $pdfResult = $receiptService->generateReceipt($donation);

                    // Send donation email to donor with PDF attachment
                    if ($donation->donor_email) {
                        $donorMail = new CauseDonationMail($donation, $donation->donor_email, $donation->donor_name, false);
                        $donorMail = new CauseDonationMail(
                            $donation,
                            $donation->donor_email,
                            $donation->donor_name,
                            false
                        );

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
                        Mail::send(new CauseDonationMail($donation, $admin->email, $admin->name, true));
                    }
                }

                $this->response['msg'] = 'Payment verified successfully';
                $this->response['data'] = $orders;
                return response()->json($this->response);
            } catch (SignatureVerificationError $e) {
                Log::error('Razorpay signature verification failed', [
                    'error' => $e->getMessage(),
                    'order_id' => $request->razorpay_order_id ?? null,
                ]);
                throw new ApiStatusZeroException('Payment signature verification failed');
            } catch (Exception $e) {
                Log::error('Error verifying Razorpay payment', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'order_id' => $request->razorpay_order_id ?? null,
                ]);
                throw new ApiStatusZeroException('Failed to verify payment: ' . $e->getMessage());
            }
        });
    }

    function donorList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $causeApplicationId = $request->input('cause_id', '');
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;

            $query = Donation::select('id', 'donor_name', 'donor_email', 'donor_contact', 'donation_amount as amount', 'is_anonymous', 'created_at')->where('donation_type_id', 1)->where('donation_id', $causeApplicationId)->orderBy('created_at', 'desc');

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $query->offset($offset)->limit($perPage)->get();

            $list = $list->each(function ($item) {
                $item->donor_name = $item->is_anonymous ? 'Anonymous' : $item->donor_name;
                return $item;
            });

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }
}
