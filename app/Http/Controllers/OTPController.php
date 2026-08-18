<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OTP;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\support\Log;
use Carbon\Carbon;
use App\Mail\RegistrationOTPMail;

class OTPController extends Controller
{
    // Send OTP
public function sendOTP(Request $request) {
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Generate OTP
    $otp = rand(100000, 999999);
    $expiryTime = now()->addMinutes(5);

    // Store OTP in the database
    OTP::updateOrCreate(
        ['email' => $request->email], // Unique email-based OTP entry
        ['otp' => $otp, 'expires_at' => $expiryTime, 'created_at' => now(), 'updated_at' => now()]
    );

    // Log for debugging
    \Log::info('OTP Generated for: ' . $request->email);
    \Log::info('Generated OTP: ' . $otp);
    \Log::info('OTP Expiry Time: ' . $expiryTime);

    // Send OTP via email using queue
    Mail::to($request->email)->send(new RegistrationOTPMail($request->email, $otp));

    return response()->json([
        'status' => true,
        'message' => 'OTP sent successfully.'
    ]);
}

//Send OTP for user signup

public function newSignUpOTP(Request $request) {
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Generate OTP
    $otp = rand(100000, 999999);
    $expiryTime = now()->addMinutes(5);

    // Store OTP in the database (no need to check user existence)
    OTP::updateOrCreate(
        ['email' => $request->email], 
        ['otp' => $otp, 'expires_at' => $expiryTime]
    );

    // Log for debugging
    \Log::info('OTP Generated for: ' . $request->email);
    \Log::info('Generated OTP: ' . $otp);

    // Send OTP via email using queue
    Mail::to($request->email)->send(new RegistrationOTPMail($request->email, $otp));

    return response()->json([
        'status' => true,
        'message' => 'OTP sent successfully.'
    ]);
}


//end of
    // Verify OTP
public function verifyOTP(Request $request) {
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'otp' => 'required|digits:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Debugging logs
    \Log::info('Verifying OTP for: ' . $request->email);
    \Log::info('Current Time: ' . now());

    // Retrieve OTP record from database
    $otpRecord = OTP::where('email', $request->email)->first();

    if (!$otpRecord) {
        return response()->json([
            'status' => false,
            'message' => 'OTP expired, please request a new one.'
        ]);
    }

    \Log::info('Stored OTP: ' . $otpRecord->otp);
    \Log::info('OTP Expiry Time: ' . $otpRecord->expires_at);

    // Check if OTP is expired
    if (now()->greaterThan($otpRecord->expires_at)) {
        return response()->json([
            'status' => false,
            'message' => 'OTP expired, please request a new one.'
        ]);
    }

    // Check if OTP is correct
    if ($request->otp != $otpRecord->otp) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP, please try again.'
        ]);
    }

    // OTP verified, remove it from the database
    $otpRecord->delete();

    return response()->json([
        'status' => true,
        'message' => 'OTP verified successfully.'
    ]);
}

public function verifySignupOTP(Request $request) {
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'otp' => 'required|digits:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    \Log::info('Verifying OTP for: ' . $request->email);
    \Log::info('Received OTP: ' . $request->otp);
    \Log::info('Current Time: ' . now());

    $otpRecord = OTP::where('email', $request->email)->latest()->first();

    // if (!$otpRecord) {
    //     return response()->json([
    //         'status' => false,
    //         'message' => 'OTP expired, please request a new one.'
    //     ]);
    // }

    \Log::info('Stored OTP: ' . $otpRecord->otp);
    \Log::info('OTP Expiry Time: ' . $otpRecord->expires_at);

    if (now()->greaterThan($otpRecord->expires_at)) {
        return response()->json([
            'status' => false,
            'message' => 'OTP expired, please request a new one.'
        ]);
    }

    if ((string) trim($request->otp) !== (string) trim($otpRecord->otp)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP, please try again.'
        ]);
    }

    $otpRecord->delete();

    return response()->json([
        'status' => true,
        'message' => 'OTP verified successfully.'
    ]);
}



}
