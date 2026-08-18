<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    function login(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);

            $user = User::where('email', $request->email)->first();
            

            if (!$user || !Hash::check($request->password, $user->password)) {
                throw new ApiStatusZeroException('Invalid email or password');
            }

            $token = $user->createToken('token')->plainTextToken;

            $data = [
                'access_token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function me(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();

            $user->load(['userPermissions.module']);

            $this->response['data'] = $user;
            return response()->json($this->response);
        });
    }
}
