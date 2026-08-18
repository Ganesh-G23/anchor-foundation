<?php

namespace App\Http\Controllers\admin;

use App\Models\Video;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VideoController extends Controller
{

    // Get all videos   
    public function index()
    {
        try {
            $video = Video::all();
            return response()->json([
                'success' => true,
                'videos' => $video
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch Videos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
         $video = Video::find($id);

                 if($video == null){
            return response()->json([
                'status' => false,
                'message' => 'video not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $video
        ]);
    }


    // Store a new video
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video_id' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'status' => 'required|integer',
            'category' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $video = Video::create([
                'video_id' => $request->video_id,
                'title' => $request->title,
                'content' => $request->content,
                'status' => $request->status,
                'category' => $request->category,
                'author' => $request->author,
                'tags' => $request->tags
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Video created successfully',
                'data' => $video
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to create video',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update an existing category
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'video_id' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'status' => 'required|integer',
            'category' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:255'
        ]);

        try {
            $video = Video::findOrFail($id);
            $video->update([
                'video_id' => $request->video_id,
                'title' => $request->title,
                'content' => $request->content,
                'status' => $request->status,
                'category' => $request->category,
                'author' => $request->author,
                'tags' => $request->tags
            ]);

            return response()->json([
                'success' => true,
                'message' => 'video updated successfully',
                'video' => $video
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update video',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete a category
    public function destroy($id)
    {
        try {
            $video = Video::findOrFail($id);
            $video->delete();

            return response()->json([
                'success' => true,
                'message' => 'Video deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete video',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
