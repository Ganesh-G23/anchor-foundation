<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HowItWork;

class HowItWorkController extends Controller
{
    // Fetch existing record
    public function index()
    {
        $howItWorks = HowItWork::first(); // Assuming only one record exists
        return response()->json($howItWorks);
    }

    // Update or create the "How It Works" section
    public function update(Request $request, $id)
{
    $howItWorks = HowItWork::updateOrCreate(
        ['id' => $id],
        [
            'title' => $request->title,
            'steps' => $request->steps ?: '[]' // Ensure it's never null
        ]
    );

    return response()->json(['message' => 'Updated successfully', 'data' => $howItWorks]);
}
}
