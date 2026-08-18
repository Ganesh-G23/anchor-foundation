<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    // Get all testimonials
    public function index() {
        // return response()->json(Testimonial::all());
        $testimonial = Testimonial::orderBy('created_at', 'desc')->get();
            return response()->json([
                'status' => true,
                'testimonial' => $testimonial
        ]);
    }

    // Get a specific testimonial
    public function show($id) {
        return response()->json(Testimonial::findOrFail($id));
    }

    // Store a new testimonial
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'message' => 'required|string',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $image = $request->file('profile_photo');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('uploads/testimonials');
            
            // Ensure the directory exists
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }

            // Move the file
            $image->move($destinationPath, $imageName);
            $photoPath = 'uploads/testimonials/' . $imageName;
        }

        $testimonial = Testimonial::create([
            'name' => $request->name,
            'location' => $request->location,
            'message' => $request->message,
            'profile_photo' => $photoPath
        ]);

        return response()->json(['message' => 'Testimonial Created', 'data' => $testimonial]);
    }

    // Update a testimonial
    public function update(Request $request, $id) {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'message' => 'required|string',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($testimonial->profile_photo && File::exists(public_path($testimonial->profile_photo))) {
                File::delete(public_path($testimonial->profile_photo));
            }

            $image = $request->file('profile_photo');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('uploads/testimonials');
            
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }

            $image->move($destinationPath, $imageName);
            $testimonial->profile_photo = 'uploads/testimonials/' . $imageName;
        }

        $testimonial->update([
            'name' => $request->name,
            'location' => $request->location,
            'message' => $request->message,
            'profile_photo' => $testimonial->profile_photo
        ]);

        return response()->json(['message' => 'Testimonial Updated', 'data' => $testimonial]);
    }

    // Delete a testimonial
    public function destroy($id) {
        $testimonial = Testimonial::findOrFail($id);
        
        if ($testimonial->profile_photo && File::exists(public_path($testimonial->profile_photo))) {
            File::delete(public_path($testimonial->profile_photo));
        }

        $testimonial->delete();

        return response()->json(['message' => 'Testimonial Deleted']);
    }
}
