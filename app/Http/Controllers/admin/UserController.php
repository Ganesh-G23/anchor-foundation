<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller 
{
    // Get all users
    public function index()
    {
        $users = User::all();
        return response()->json(['users' => $users]);
    }

    // Store a new user
    public function store(Request $request)
    {
        \Log::info('Request received:', $request->all()); // Log incoming request

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|string',
            'permissions' => 'nullable|array'
        ]);

        // if ($request->fails()) {
        //     return response()->json([
        //         'status' => false,
        //         'errors' => $request->errors()
        //     ]);
        // } 

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'permissions' => json_encode($request->permissions), // Store as JSON string
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User created successfully'
        ]);
    }

    // Delete a user by ID
    public function destroy($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}
