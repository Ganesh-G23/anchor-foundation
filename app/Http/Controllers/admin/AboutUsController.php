<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;

class AboutUsController extends Controller
{
    public function index()
    {
        $aboutus = AboutUs::first();

        if (!$aboutus) {
            return response()->json(['message' => 'About Us not found'], 404);
        }

        return response()->json($aboutus);
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'donation_description' => 'required|string',
            'volunteer_description' => 'required|string',
            'video_id' => 'required|string'
        ]);

        $aboutus = AboutUs::first();

        if (!$aboutus) {
            return response()->json(['message' => 'About Us not found'], 404);
        }

        $aboutus->update([
            'title' => $request->title,
            'description' => $request->description,
            'donation_description' => $request->donation_description,
            'volunteer_description' => $request->volunteer_description,
            'video_id' => $request->video_id
        ]);

        return response()->json(['message' => 'About Us updated successfully']);
    }
}
