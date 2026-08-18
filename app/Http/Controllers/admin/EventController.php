<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use App\Models\Event;
use Illuminate\Http\Request;
use illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\EventImage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event = Event::orderBy('created_at', 'desc')->get();
        return response()->json([
            'status' => true,
            'event' => $event
        ]);
    }

    public function showBySlug($slug)
    {
    $event = Event::where('slug', $slug)->firstOrFail();

    return response()->json([
        'status' => true,
        'event' => $event
    ]);
    }

    public function limitedEvents(Request $request)
    {
        $query = Event::orderBy('created_at', 'desc');

        // Apply limit, default to 10 if not provided
        $limit = $request->input('limit', 3);

        $events = $query->take($limit)->get();

        return response()->json([
            'status' => true,
            'events' => $events
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        } 
        $model = new Event();

        $model->title = $request->title;
        $model->slug = Str::slug($request->slug);
        $model->description = $request->description;
        $model->short_desc = $request->short_desc;
        $model->status = $request->status;
        $model->location = $request->location;
        $model->event_date = $request->event_date;
        $model->event_goal = $request->event_goal;
        // $model->image = $request->image;
        $model->save();

                 // save temp images

         if($request->imageId > 0){

            $tempImage = EventImage::find($request->imageId);

            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName =strtotime('now').$model->id.'.'.$ext;

                //create small thumbnail here

                $soucrePath = public_path('uploads/temp/'.$tempImage->name);

                $destPath = public_path('uploads/event/small/'.$fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(400, 380);
                $image->save($destPath);

                //create large thumbnail here

                $destPath = public_path('uploads/event/large/'.$fileName);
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
            'message' => 'Event created successfully'
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $event = Event::find($id);

        if($event == null){
            return response()->json([
                'status' => false,
                'message' => 'Event not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $event
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $event = Event::find($id);

    if ($event == null) {
        return response()->json([
            'status' => false,
            'message' => 'Event not found'
        ]);
    }

    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'imageId' => 'nullable|integer'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Update news details
        $event->title = $request->title;
        $event->slug = Str::slug($request->slug);
        $event->description = $request->description;
        $event->short_desc = $request->short_desc;
        $event->status = $request->status;
        $event->location = $request->location;
        $event->event_date = $request->event_date;
        $event->event_goal = $request->event_goal;
        // $model->image = $request->image;

    // Replace image if new imageId is provided
    if ($request->imageId > 0) {
        $oldImage = $event->image;
        $tempImage = EventImage::find($request->imageId);

        if ($tempImage != null) {
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);
            $fileName = strtotime('now') . $event->id . '.' . $ext;

            // Create small thumbnail
            $sourcePath = public_path('uploads/temp/' . $tempImage->name);
            $destPathSmall = public_path('uploads/event/small/' . $fileName);
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);
            $image->coverDown(400, 380);
            $image->save($destPathSmall);

            // Create large thumbnail
            $destPathLarge = public_path('uploads/event/large/' . $fileName);
            $image = $manager->read($sourcePath);
            $image->scaleDown(1200);
            $image->save($destPathLarge);

            $event->image = $fileName;

            // Delete old images
            if ($oldImage != '') {
                File::delete(public_path('uploads/event/large/' . $oldImage));
                File::delete(public_path('uploads/event/small/' . $oldImage));
            }

            // Save blog with new image
            $event->save();
        }
    } else {
        $event->save();
    }

    return response()->json([
        'status' => true,
        'message' => 'Event updated successfully'
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $event = Event::find($id);

                 if($event == null){
            return response()->json([
                'status' => false,
                'message' => 'Event not found'
            ]);
        }
        $event->delete();
          return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully'
        ]);
    }
}
