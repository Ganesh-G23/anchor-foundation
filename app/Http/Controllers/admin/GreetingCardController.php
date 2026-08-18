<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\GreetingCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use App\Models\GreetingCardImage;


class GreetingCardController extends Controller {
    
    // **1. Fetch all Greeting Cards**
    public function index() {
    $cards = GreetingCard::with('images')->orderBy('created_at', 'desc')->get();
    return response()->json(['status' => true, 'cards' => $cards]);
}

    // **2. Store a new Greeting Card**
public function store(Request $request) {
    $validator = Validator::make($request->all(), [
        'category' => 'required|string',
        'message' => 'nullable|string',
        'images' => 'required|array',
        'images.*' => 'required|mimes:jpeg,png,jpg,svg,avif,gif|max:4048'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()]);
    }

    // Create the greeting card entry FIRST
    $card = GreetingCard::create([
        'category' => $request->category,
        'message' => $request->message
    ]);

    // Check if images exist
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $this->processImage($image, $card);
        }
    }

    return response()->json(['status' => true, 'message' => 'Greeting Cards Created Successfully', 'data' => $card], 201);
}


    // **3. Fetch a Single Greeting Card**
        public function show($id) {
            $card = GreetingCard::with('images')->find($id);

            if (!$card) {
                return response()->json(['status' => false, 'message' => 'Greeting Card not found']);
            }

            return response()->json(['status' => true, 'data' => $card]);
        }

    // **4. Update Greeting Card**
    public function update(Request $request, $id) {
    $card = GreetingCard::find($id);

    if (!$card) {
        return response()->json(['status' => false, 'message' => 'Greeting Card not found']);
    }

    $validator = Validator::make($request->all(), [
        'category' => 'required|string',
        'message' => 'nullable|string',
        'existingImages' => 'nullable|array',
        'existingImages.*' => 'integer',
        'images' => 'nullable|array',
        'images.*' => 'mimes:jpeg,png,jpg,svg,avif,gif|max:4048'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()]);
    }

    // Update text fields
    $card->category = $request->category;
    $card->message = $request->message;
    $card->save();

    // Handle existing images - remove images that are not sent in request
    $existingImageIds = $request->input('existingImages', []);
    GreetingCardImage::where('greeting_card_id', $id)
        ->whereNotIn('id', $existingImageIds)
        ->delete();

    // Handle new images
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $this->processImage($image, $card);
        }
    }

    return response()->json(['status' => true, 'message' => 'Greeting Card Updated', 'data' => $card]);
}


    // **5. Delete Greeting Card**
    public function destroy($id) {
    $card = GreetingCard::with('images')->find($id);

    if (!$card) {
        return response()->json(['status' => false, 'message' => 'Greeting Card not found']);
    }

    // Delete the main images if they exist
    if ($card->large_image) {
        File::delete(public_path('uploads/greeting/large/' . $card->large_image));
    }
    if ($card->small_image) {
        File::delete(public_path('uploads/greeting/small/' . $card->small_image));
    }

    // Delete all associated images from the database and storage
    foreach ($card->images as $image) {
        File::delete(public_path('uploads/greeting/small/' . $image->image));
        File::delete(public_path('uploads/greeting/large/' . $image->image));
        $image->delete();
    }

    // Delete the greeting card record
    $card->delete();

    return response()->json(['status' => true, 'message' => 'Greeting Card Deleted Successfully']);
}

public function deleteImage(Request $request, $id)
{
    $card = GreetingCard::find($id);
    if (!$card) {
        return response()->json(['status' => false, 'message' => 'Card not found'], 404);
    }

    $imageToDelete = $request->image;

    // Find the image record in the database
    $imageRecord = GreetingCardImage::where('greeting_card_id', $id)
        ->where('small_image', $imageToDelete)
        ->orWhere('large_image', $imageToDelete)
        ->first();

    if (!$imageRecord) {
        return response()->json(['status' => false, 'message' => 'Image not found in database'], 404);
    }

    // Remove the image from storage
    $smallImagePath = public_path("uploads/greeting/small/{$imageRecord->small_image}");
    $largeImagePath = public_path("uploads/greeting/large/{$imageRecord->large_image}");

    if (file_exists($smallImagePath)) {
        unlink($smallImagePath);
    }
    if (file_exists($largeImagePath)) {
        unlink($largeImagePath);
    }

    // Delete the record from the database
    $imageRecord->delete();

    return response()->json(['status' => true, 'message' => 'Image deleted successfully']);
}


    // **6. Increase Download Count**
    public function incrementDownload($id) {
        $card = GreetingCard::find($id);
        if (!$card) {
            return response()->json(['status' => false, 'message' => 'Greeting Card not found']);
        }
        $card->increment('downloads');
        return response()->json(['status' => true, 'message' => 'Download Count Updated']);
    }

    // **7. Increase Share Count**
    public function incrementShare($id) {
        $card = GreetingCard::find($id);
        if (!$card) {
            return response()->json(['status' => false, 'message' => 'Greeting Card not found']);
        }
        $card->increment('shares');
        return response()->json(['status' => true, 'message' => 'Share Count Updated']);
    }

    // **Helper Function: Process Image Upload**
    private function processImage($image, $card) {
    $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
    $manager = new ImageManager(Driver::class);
    $sourcePath = $image->getRealPath();

    // Resize and save small image
    $smallDestPath = public_path('uploads/greeting/small/' . $fileName);
    $imageResized = $manager->read($sourcePath);
    $imageResized->coverDown(400, 380);
    $imageResized->save($smallDestPath);

    // Resize and save large image
    $largeDestPath = public_path('uploads/greeting/large/' . $fileName);
    $imageResized = $manager->read($sourcePath);
    $imageResized->scaleDown(1200);
    $imageResized->save($largeDestPath);

    // Store image paths in database
    GreetingCardImage::create([
        'greeting_card_id' => $card->id,
        'small_image' => $fileName,
        'large_image' => $fileName
    ]);
}

}
