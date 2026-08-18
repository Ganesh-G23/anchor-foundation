<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Cause;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Mail;
use App\Mail\DonationReceiptMail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DonationController extends Controller
{
public function index(Request $request)
{
    $query = Donation::query();

    // Search by donor name or city
    if ($request->has('search')) {
        $search = $request->input('search');
        $query->where('donor_name', 'LIKE', "%{$search}%")
              ->orWhere('city', 'LIKE', "%{$search}%");
    }

    // Filter by payment status
    if ($request->has('status') && $request->status !== 'all') {
        $query->where('payment_status', $request->status);
    }

    // Filter by date range
    if ($request->has('start_date') && $request->has('end_date')) {
        $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
    }

    // Sorting (default: latest donations first)
    if ($request->has('sort_by')) {
        $sortColumn = $request->sort_by === 'amount' ? 'amount' : 'created_at';
        $query->orderBy($sortColumn, $request->has('sort_order') ? $request->sort_order : 'desc');
    } else {
        $query->orderBy('created_at', 'desc');
    }

    $donations = $query->paginate(10);
    return response()->json($donations);
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cause_id' => 'required|exists:causes,id',
            'donor_name' => 'required|string',
            'email' => 'required|email',
            'mobile' => 'required|string',
            'city' => 'required|string',
            'amount' => 'required|numeric|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 400);
        }

        $donation = Donation::create($request->all());

        return response()->json(['status' => true, 'message' => 'Donation recorded', 'donation' => $donation]);
    }

    public function initiatePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'donation_id' => 'required|exists:donations,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 400);
        }

        $donation = Donation::find($request->donation_id);
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $order = $api->order->create([
            'receipt' => "donation_" . $donation->id,
            'amount' => $donation->amount * 100,
            'currency' => 'INR',
            'payment_capture' => 1
        ]);

        return response()->json(['status' => true, 'order' => $order]);
    }

    public function verifyPayment(Request $request)
{
    $validator = Validator::make($request->all(), [
        'donation_id' => 'required|exists:donations,id',
        'transaction_id' => 'required|string',
        'payment_status' => 'required|string'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()], 400);
    }

    $donation = Donation::find($request->donation_id);
    $donation->update([
        'transaction_id' => $request->transaction_id,
        'payment_status' => $request->payment_status
    ]);

    if ($request->payment_status == 'success') {
        $cause = Cause::find($donation->cause_id);
        $cause->increment('raised_amount', $donation->amount);

        // ✅ Send email receipt to donor
        Mail::to($donation->email)->send(new DonationReceiptMail($donation));
    }

    return response()->json(['status' => true, 'message' => 'Payment verified successfully']);
}
public function generateQrCodePayment(Request $request)
{
    $validator = Validator::make($request->all(), [
        'donation_id' => 'required|exists:donations,id'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()], 400);
    }

    $donation = Donation::find($request->donation_id);
    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    // ✅ Generate Payment Link
    $response = $api->paymentLink->create([
        'amount' => $donation->amount * 100,
        'currency' => 'INR',
        'description' => "Donation for " . ($donation->cause->title ?? 'General Cause'),
        'callback_url' => url('/api/payment/verify-razorpay'),
        'callback_method' => 'get',
    ]);

    // ✅ Generate QR Code
    $qrCode = QrCode::size(200)->generate($response['short_url']);

    return response()->json([
        'status' => true,
        'payment_link' => $response['short_url'],
        'qr_code' => base64_encode($qrCode)
    ]);
}
}
