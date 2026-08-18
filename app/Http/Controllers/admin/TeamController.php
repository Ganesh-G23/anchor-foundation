<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use App\Models\Team;
use Illuminate\Http\Request;
use illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\TeamImage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $team = Team::orderBy('created_at', 'desc')->get();
            return response()->json([
                'status' => true,
                'team' => $team
        ]);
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
    public function store(Request $request)
    {
        $validator = validator::make($request->all(), [
            'name' => 'required',
            'age' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        } 
        $model = new Team();

        $model->name = $request->name;
        $model->mobile = $request->mobile;
        $model->role = $request->role;
        $model->age = $request->age;
        $model->experience = $request->experience;
        $model->overall_experience = $request->overall_experience;
        $model->short_desc = $request->short_desc;
        $model->status = $request->status;
        $model->address = $request->address;
        $model->city = $request->city;
        $model->state = $request->state;

        $model->save();

                 // save temp images

         if($request->imageId > 0){

            $tempImage = TeamImage::find($request->imageId);

            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName =strtotime('now').$model->id.'.'.$ext;

                //create small thumbnail here

                $soucrePath = public_path('uploads/temp/'.$tempImage->name);

                $destPath = public_path('uploads/team/small/'.$fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(280, 320);
                $image->save($destPath);


                $model->image = $fileName;
                $model->save();
            }
         }

        return response()->json([
            'status' => true,
            'message' => 'Team created successfully'
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $team = Team::find($id);

        if($team == null){
            return response()->json([
                'status' => false,
                'message' => 'team not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $team
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $team = Team::find($id);

    if ($team == null) {
        return response()->json([
            'status' => false,
            'message' => 'team not found'
        ]);
    }

    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'imageId' => 'nullable|integer'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Update news details
       
        $team->name = $request->name;
        $team->mobile = $request->mobile;
        $team->role = $request->role;
        $team->age = $request->age;
        $team->experience = $request->experience;
        $team->overall_experience = $request->overall_experience;
        $team->short_desc = $request->short_desc;
        $team->status = $request->status;
        $team->address = $request->address;
        $team->city = $request->city;
        $team->state = $request->state;

    // Replace image if new imageId is provided
    if ($request->imageId > 0) {
        $oldImage = $team->image;
        $tempImage = TeamImage::find($request->imageId);

        if ($tempImage != null) {
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);
            $fileName = strtotime('now') . $team->id . '.' . $ext;

            // Create small thumbnail
            $sourcePath = public_path('uploads/temp/' . $tempImage->name);
            $destPathSmall = public_path('uploads/team/small/' . $fileName);
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);
            $image->coverDown(280, 320);
            $image->save($destPathSmall);


            $team->image = $fileName;

            // Delete old images
            if ($oldImage != '') {
                File::delete(public_path('uploads/team/small/' . $oldImage));
            }

            // Save blog with new image
            $team->save();
        }
    } else {
        $team->save();
    }

    return response()->json([
        'status' => true,
        'message' => 'team updated successfully'
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
     {
        $team = Team::find($id);

                 if($team == null){
            return response()->json([
                'status' => false,
                'message' => 'team not found'
            ]);
        }
        $team->delete();
          return response()->json([
            'status' => true,
            'message' => 'team deleted successfully'
        ]);
    }
}
