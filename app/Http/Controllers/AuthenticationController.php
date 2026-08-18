<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthenticationController extends Controller
{
public function authenticate(Request $request){
    // Validate request
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $credentials = [
        'email' => $request->email,
        'password' => $request->password
    ];

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $token = $user->createToken('token')->plainTextToken;

        return response()->json([
            'status' => true,
            'token' => $token,
            'id' => $user->id,
            'role' => $user->role,
            'permissions' => json_decode($user->permissions) // Return stored permissions
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Either email or password is incorrect'
        ], 401);
    }
}


    public function logout(Request $request){
     
       if (Auth::guard('web')->check()) {
        $user = Auth::guard('web')->user();
        $user->tokens()->delete(); // Delete all tokens

        Auth::guard('web')->logout(); // Logout the user

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'User is not authenticated'
    ]);
    }
}
