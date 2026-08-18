<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;

class PartnerController extends Controller
{
    // Get all partners
   public function index()
    {
        $news = Partner::orderBy('created_at', 'desc')->get();
        return response()->json([
            'status' => true,
            'partner' => $news
        ]);
    }

    // Store a new partner
public function store(Request $request)
{
    // Validate inputs, ensure logo is required
    $request->validate([
        'name' => 'required|string',
        'website_url' => 'nullable|url',
        'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Check if file is received
    if (!$request->hasFile('logo')) {
        return response()->json(['error' => 'Logo file is required but not received'], 400);
    }

    // Log request to debug
    \Log::info("Received Logo File: ", ['logo' => $request->file('logo')]);

    // Store file
    $file = $request->file('logo');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('uploads/partner'), $filename);
    $logoPath = 'uploads/partner/' . $filename;

    // Insert into DB
    $partner = Partner::create([
        'name' => $request->name,
        'website_url' => $request->website_url,
        'logo' => $logoPath
    ]);

    return response()->json(['message' => 'Partner added successfully', 'partner' => $partner]);
}




    // Update a partner
    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'website_url' => 'nullable|url',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo
            if (file_exists(public_path($partner->logo))) {
                unlink(public_path($partner->logo));
            }
            $logo = $request->file('logo');
            $filename = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('uploads/partner'), $filename);
            $partner->logo = 'uploads/partner/' . $filename;
        }

        $partner->name = $request->name;
        $partner->website_url = $request->website_url;
        $partner->save();

        return response()->json($partner, 200);
    }

    // Delete a partner
    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);

        // Delete logo file
        if (file_exists(public_path($partner->logo))) {
            unlink(public_path($partner->logo));
        }

        $partner->delete();
        return response()->json(['message' => 'Partner deleted successfully'], 200);
    }
}
