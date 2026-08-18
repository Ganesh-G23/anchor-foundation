<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrivacyPolicy;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        $policy = PrivacyPolicy::first();

        if (!$policy) {
            return response()->json(['message' => 'Privacy policy not found'], 404);
        }

        return response()->json($policy);
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $policy = PrivacyPolicy::first();

        if (!$policy) {
            return response()->json(['message' => 'Privacy policy not found'], 404);
        }

        $policy->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return response()->json(['message' => 'Privacy policy updated successfully']);
    }
}
