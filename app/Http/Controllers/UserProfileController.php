<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;


class UserProfileController extends Controller
{
    // User Registration Method
 public function userRegisteration(Request $request)
{
    // Validate request (excluding unique email check)
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'nullable|min:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Check if user already exists
    $existingUser = UserProfile::where('email', $request->email)->first();

    if ($existingUser) {
    // Do not use session-based login for APIs
    $token = $existingUser->createToken('token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'User already exists, logged in successfully',
            'token' => $token,
            'id' => $existingUser->id,
            'name'=>$existingUser->name
        ]);
    }
 // Generate a random password (8-character mix of letters and numbers)
    $randomPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
    // Create new user profile
    $userProfile = new UserProfile();
    $userProfile->name = $request->name;
    $userProfile->email = $request->email;
    $userProfile->mobile = $request->mobile;
     $userProfile->password = Hash::make($randomPassword); // Store hashed password
    $userProfile->remember_token = \Str::random(60);
    $userProfile->save();

    // Send email with credentials
    Mail::send([], [], function ($message) use ($userProfile, $randomPassword) {
    $message->to($userProfile->email)
        ->subject('Welcome to Our Service')
        ->html( // ✅ Use html() instead of setBody()
            'Dear ' . $userProfile->name . ',<br><br>Your account has been successfully created.<br><br>' .
            '<b>Email:</b> ' . $userProfile->email . '<br>' .
            '<b>Password:</b> ' . $randomPassword . '<br><br>Please change your password after logging in.'
        );
    });


    // Log in the new user
    $token = $userProfile->createToken('token')->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'User registered successfully',
        'token' => $token,
        'id' => $userProfile->id,
        'name' => $userProfile->name,
    ]);
}

public function userSignUp(Request $request)
{
    // Validate request including unique checks
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:user_profiles,email', // Added unique rule
        'mobile' => 'required|regex:/^[0-9]{10}$/|unique:user_profiles,mobile',
        'password' => 'required|min:8'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422); // Added status code
    }

    // Create new user profile
    $userProfile = new UserProfile();
    $userProfile->name = $request->name;
    $userProfile->email = $request->email;
    $userProfile->mobile = $request->mobile;
    $userProfile->password = Hash::make($request->password); // Fixed variable name
    $userProfile->remember_token = \Str::random(60);
    $userProfile->save();

    // Generate token for the new user
    $token = $userProfile->createToken('token')->plainTextToken;

    // Send email with credentials
    $password = $request->password; // Store password for email
    Mail::send([], [], function ($message) use ($userProfile, $password) {
    $message->to($userProfile->email)
        ->subject('Welcome to Our Service')
        ->html( // ✅ Use html() instead of setBody()
            'Dear ' . $userProfile->name . ',<br><br>Your account has been successfully created.<br><br>' .
            '<b>Email:</b> ' . $userProfile->email . '<br>' .
            '<b>Password:</b> ' . $password . '<br><br>'
        );
    });

    return response()->json([
        'status' => true,
        'message' => 'User registered successfully',
        'token' => $token,
        'id' => $userProfile->id,
        'name' => $userProfile->name,
    ], 201); // Added status code
}

// get user data
public function show($id)
{
    $user = UserProfile::find($id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => $user
    ]);
}

// User Profile Update Method
public function update(Request $request, $id)
{
    $user = UserProfile::find($id);

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'required|regex:/^[0-9]{10}$/|unique:user_profiles,mobile,' . $id,
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Update user details
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->pan_number = $request->pan_number;
        $user->pan_name = $request->pan_name;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->pincode = $request->pincode;
        $user->country = $request->country;

        // Handle profile picture upload
    if ($request->hasFile('profile_pic')) {
        $file = $request->file('profile_pic');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Delete old profile picture if exists
        if ($user->profile_pic) {
            Storage::delete('public/uploads/users/profile_pic/' . $user->profile_pic);
        }
        $file->move(public_path('uploads/users/profile_pic'), $filename);
        $user->profile_pic = 'uploads/users/profile_pic' . $filename;
        $user->profile_pic = $filename;
    }

        $user->save();

    return response()->json(['message' => 'Profile updated successfully', 'user' => $user]);
    }

//end of user profile update method

// User Login Method
public function customerLogin(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|string|min:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Check if user exists
    $user = UserProfile::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid email or password'
        ]);
    }

    // Generate Token
    $token = $user->createToken('customer_token')->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'Login successful',
        'token' => $token,
        'id' => $user->id,
        'name' => $user->name
    ]);
}


    // User Logout Method
public function userLogout(Request $request)
{
    $user = Auth::guard('customer')->user();
    if ($user) {
        $user->tokens()->delete();
        Auth::guard('customer')->logout();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'User not authenticated',
    ]);
}


//send otp for signup to verify and reset password

public function sendSignUpOtp(Request $request)
{
    $request->validate(['email' => 'required|email']);

    // Check if the user exists
    $user = UserProfile::where('email', $request->email)->first();
    if (!$user) {
        return response()->json(['status' => false, 'message' => 'Email not found.'], 404);
    }

    // Generate OTP
    $otp = rand(100000, 999999);
    Cache::put('otp_' . $request->email, $otp, now()->addMinutes(10));

    // Send email with OTP
    Mail::send([], [], function ($message) use ($user, $otp) {
        $message->to($user->email)
            ->subject('Email Verification OTP')
            ->html("Dear {$user->name},<br>Your OTP for Email Verification is: <b>{$otp}</b>. It is valid for 10 minutes.");
    });

    return response()->json(['status' => true, 'message' => 'OTP sent to your email.']);
}

public function verifyOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp' => 'required|numeric'
    ]);

    $cachedOtp = Cache::get('otp_' . $request->email);
    if (!$cachedOtp || $cachedOtp != $request->otp) {
        return response()->json(['status' => false, 'message' => 'Invalid OTP.'], 400);
    }

    // Clear OTP from cache after successful verification
    Cache::forget('otp_' . $request->email);

    return response()->json(['status' => true, 'message' => 'OTP verified.']);
}

public function resetPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:8'
    ]);

    $user = UserProfile::where('email', $request->email)->first();
    if (!$user) {
        return response()->json(['status' => false, 'message' => 'User not found.'], 404);
    }

    // Update password
    $user->password = Hash::make($request->password);
    $user->save();

    return response()->json(['status' => true, 'message' => 'Password updated successfully.']);
}

//quick raise fund OTP

public function sendOtp(Request $request)
{
    $request->validate(['email' => 'required|email']);

    // Generate OTP
    $otp = rand(100000, 999999);
    Cache::put('otp_' . $request->email, $otp, now()->addMinutes(10));

    // Send email with OTP
    Mail::send([], [], function ($message) use ($request, $otp) {
        $message->to($request->email)
            ->subject('Email Verification OTP')
            ->html("Your OTP for Email Verification is: <b>{$otp}</b>. It is valid for 10 minutes.");
    });

    return response()->json(['status' => true, 'message' => 'OTP sent to your email.']);
}


}
