<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use App\Models\Cause;
use Illuminate\Http\Request;
use illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\CauseImage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class CauseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Cause::where('is_publish', true)
        ->orderBy('is_featured', 'desc') // Featured causes first
        ->orderBy('created_at', 'desc'); // Then latest created causes

    if ($request->has('category') && !empty($request->category)) {
        $query->where('category', $request->category);
    }
    if ($request->has('is_urgent') && $request->is_urgent == '1') {
        $query->where('is_urgent', true);
    }

    return response()->json([
        'status' => true,
        'causes' => $query->get()
    ]);
}

    public function getAllforAdmin(Request $request)
{
    

    $query = Cause::orderBy('created_at', 'desc');

    if ($request->has('category') && !empty($request->category)) {
        $query->where('category', $request->category);
    }

    return response()->json([
        'status' => true,
        'causes' => $query->get()
    ]);
}

public function myCauses()
{
    $userId = auth()->id(); // ✅ Use this instead of $user->id
    $causes = Cause::where('created_by', $userId)->orderBy('created_at', 'desc')->get();

    return response()->json([
        'status' => true,
        'causes' => $causes // ✅ Ensure response key matches the frontend
    ]);
}
public function showCampaign($id)
    {
         $cause = Cause::find($id);

        if($cause == null){
            return response()->json([
                'status' => false,
                'message' => 'cause not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $cause
        ]);
    }
public function pendingCauses()
{
    $causes = Cause::where('is_publish', false)->orderBy('created_at', 'desc')->get();
    return response()->json(['status' => true, 'causes' => $causes]);
}
public function approvedCauses()
{
    $causes = Cause::where('is_publish', true)->orderBy('created_at', 'desc')->get();

    return response()->json(['status' => true, 'causes' => $causes]);
}

public function urgentNeeds()
{
    $causes = Cause::where('is_urgent', true)->orderBy('created_at', 'desc')->get();

    return response()->json(['status' => true, 'causes' => $causes]);
}

public function limitedCauses(Request $request)
{
    $query = Cause::orderBy('created_at', 'desc');

    // Apply limit, default to 10 if not provided
    $limit = $request->input('limit', 10);

    $causes = $query->take($limit)->get();

    return response()->json([
        'status' => true,
        'causes' => $causes
    ]);
}

public function showBySlug($slug)
{
    return Cause::where('slug', $slug)->firstOrFail();
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeByAdmin(Request $request)
    {
        $validator = validator::make($request->all(), [
            'title' => 'required',
            'slug' => 'required|unique:causes,slug',
            'category' => 'required',
            'docs' => 'nullable|mimes:pdf|max:20480'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        } 
        $admin = auth()->guard('admin')->user();
        $model = new Cause();

        $model->is_urgent = $request->is_urgent;
        $model->is_featured = $request->is_featured;
        // $model->is_completed = $request->is_completed;
        $model->created_by = $admin->id;
        $model->status = 'active';
        $model->created_by_admin = $admin->id;
        $model->is_publish = true;
        $model->benefit_to = $request->benefit_to;
        $model->relationship = $request->relationship;
        $model->name = $request->name;
        $model->age = $request->age;
        $model->gender = $request->gender;
        $model->address = $request->address;
        $model->mobile = $request->mobile;
        $model->video_id = $request->video_id;
        $model->city = $request->city;
        $model->title = $request->title;
        $model->slug = Str::slug($request->slug);
        $model->content = $request->content;
        $model->short_desc = $request->short_desc;
        $model->category = $request->category;
        $model->goal = $request->goal;
        $model->docs = $request->docs;
        $model->hospital_Name = $request->hospital_Name;
        $model->hospital_city = $request->hospital_city;
        $model->ailment = $request->ailment;

        if ($request->hasFile('docs')) {
            $file = $request->file('docs');
            $fileName = time() . '_' . $file->getClientOriginalName(); // Unique file name
            $file->move(public_path('uploads/cause/docs/'), $fileName); // Store in public/uploads/causes/docs

            $model->docs = $fileName; // Save the file name in the database
        }

        $model->save();

                 // save temp images

         if($request->imageId > 0){

            $tempImage = CauseImage::find($request->imageId);

            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName =strtotime('now').$model->id.'.'.$ext;

                //create small thumbnail here

                $soucrePath = public_path('uploads/temp/'.$tempImage->name);

                $destPath = public_path('uploads/cause/small/'.$fileName);

                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(400, 380);
                $image->save($destPath);

                //create large thumbnail here

                $destPath = public_path('uploads/cause/large/'.$fileName);

                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->scaleDown(1200);
                $image->save($destPath);

                $model->image = $fileName;
                $model->save();
            }
         }

        return response()->json([
            'status' => true,
            'message' => 'Cause created successfully',
            'cause_id' => $model->id
        ]);

    }
    public function storeByCustomer(Request $request)
    {
        $validator = validator::make($request->all(), [
            'title' => 'required',
            'slug' => 'required|unique:causes,slug',
            'category' => 'required',
            'docs' => 'nullable|mimes:pdf|max:20480'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        } 
        if (!auth()->guard('customer')->check()) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }
        $customer = auth()->guard('customer')->user();
        $model = new Cause();

        // $model->is_urgent = $request->is_urgent;
        // $model->is_featured = $request->is_featured;s
        // $model->is_completed = $request->is_completed;
        $model->created_by = $customer->id;
        $model->status = 'pending';
        $model->created_by_needy = $customer->id;
        $model->is_publish = false;
        $model->benefit_to = $request->benefit_to;
        $model->relationship = $request->relationship;
        $model->name = $request->name;
        $model->age = $request->age;
        $model->gender = $request->gender;
        $model->video_id = $request->video_id;
        $model->address = $request->address;
        $model->mobile = $request->mobile;
        $model->city = $request->city;
        $model->title = $request->title;
        $model->slug = Str::slug($request->slug);
        $model->content = $request->content;
        $model->short_desc = $request->short_desc;
        $model->category = $request->category;
        $model->goal = $request->goal;
        $model->docs = $request->docs;
        $model->hospital_Name = $request->hospital_Name;
        $model->hospital_city = $request->hospital_city;
        $model->ailment = $request->ailment;

        if ($request->hasFile('docs')) {
            $file = $request->file('docs');
            $fileName = time() . '_' . $file->getClientOriginalName(); // Unique file name
            $file->move(public_path('uploads/cause/docs/'), $fileName); // Store in public/uploads/causes/docs

            $model->docs = $fileName; // Save the file name in the database
        }

        $model->save();

                 // save temp images

         if($request->imageId > 0){

            $tempImage = CauseImage::find($request->imageId);

            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName =strtotime('now').$model->id.'.'.$ext;

                //create small thumbnail here

                $soucrePath = public_path('uploads/temp/'.$tempImage->name);

                $destPath = public_path('uploads/cause/small/'.$fileName);

                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(400, 380);
                $image->save($destPath);

                //create large thumbnail here

                $destPath = public_path('uploads/cause/large/'.$fileName);

                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->scaleDown(1200);
                $image->save($destPath);

                $model->image = $fileName;
                $model->save();
            }
         }

        return response()->json([
            'status' => true,
            'message' => 'Cause created successfully',
            'cause_id' => $model->id
        ]);

    }
    /**
     * Display the specified resource.
     */
public function show($id)
    {
         $cause = Cause::find($id);

        if($cause == null){
            return response()->json([
                'status' => false,
                'message' => 'cause not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $cause
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cause $cause)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $cause = Cause::find($id);

    if ($cause == null) {
        return response()->json([
            'status' => false,
            'message' => 'cause not found'
        ]);
    }

    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'slug' => [
            'required',
            Rule::unique('causes', 'slug')->ignore($id), // Exclude current record
        ],
        'imageId' => 'nullable|integer'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Update blog details
        $cause->name = $request->name;
        $cause->address = $request->address;
        $cause->mobile = $request->mobile;
        $cause->city = $request->city;
        $cause->video_id = $request->video_id;
        $cause->title = $request->title;
        $cause->slug = Str::slug($request->slug);
        $cause->content = $request->content;
        $cause->short_desc = $request->short_desc;
        $cause->status = $request->status;
        $cause->category = $request->category;
        $cause->goal = $request->goal;

    // Replace image if new imageId is provided
    if ($request->imageId > 0) {
        $oldImage = $cause->image;
        $tempImage = CauseImage::find($request->imageId);

        if ($tempImage != null) {
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);
            $fileName = strtotime('now') . $cause->id . '.' . $ext;

            // Create small thumbnail
            $sourcePath = public_path('uploads/temp/' . $tempImage->name);
            $destPathSmall = public_path('uploads/cause/small/' . $fileName);
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);
            $image->coverDown(400, 380);
            $image->save($destPathSmall);

            // Create large thumbnail
            $destPathLarge = public_path('uploads/cause/large/' . $fileName);

            $image = $manager->read($sourcePath);
            $image->scaleDown(1200);
            $image->save($destPathLarge);

            $cause->image = $fileName;

            // Delete old images
            if ($oldImage != '') {
                File::delete(public_path('uploads/cause/large/' . $oldImage));
                File::delete(public_path('uploads/cause/small/' . $oldImage));
            }

            // Save blog with new image
            $cause->save();
        }
    } else {
        $cause->save();
    }

    return response()->json([
        'status' => true,
        'message' => 'cause updated successfully'
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cause = Cause::find($id);

                 if($cause == null){
            return response()->json([
                'status' => false,
                'message' => 'cause not found'
            ]);
        }
        $cause->delete();
          return response()->json([
            'status' => true,
            'message' => 'cause deleted successfully'
        ]);
    }

    public function approve($id)
{
    $cause = Cause::find($id);

    if (!$cause) {
        return response()->json(['status' => false, 'message' => 'Cause not found']);
    }

    if ($cause->is_approved) {
        return response()->json(['status' => false, 'message' => 'Cause already approved']);
    }

    $cause->is_approved = true;
    $cause->approved_by = auth()->id();
    $cause->save();

    return response()->json(['status' => true, 'message' => 'Cause approved successfully']);
}

}
