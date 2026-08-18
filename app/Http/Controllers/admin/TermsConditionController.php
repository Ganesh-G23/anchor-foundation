<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TermsCondition;

class TermsConditionController extends Controller
{
    public function index()
    {
        $policy = TermsCondition::first();

        if (!$policy) {
            return response()->json(['message' => 'Terms policy not found'], 404);
        }

        return response()->json($policy);
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $policy = TermsCondition::first();

        if (!$policy) {
            return response()->json(['message' => 'Terms policy not found'], 404);
        }

        $policy->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return response()->json(['message' => 'Terms policy updated successfully']);
    }
}
