<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\ProgramPlaylist;
use App\Models\ProgramPlaylistVideo;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = ProgramPlaylist::orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('playlist_id', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $programs = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => (int) $page,
                'per_page' => (int) $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => (int) ceil($numRows / $perPage),
                'list' => $programs,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $program = ProgramPlaylist::find($id);
            if (!$program) throw new ApiStatusZeroException('Program not found');

            $this->response['data'] = $program;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'image' => 'nullable|string|max:255',
                'playlist_id' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:1,0',
            ]);

            $id = $request->id;
            if ($id) {
                $program = ProgramPlaylist::find($id);
                if (!$program) throw new ApiStatusZeroException('Program not found');
            } else {
                $program = new ProgramPlaylist();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/program', 'program');
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $program->image = $image;
            }
            $program->name = $request->name;
            $program->playlist_id = $request->playlist_id;
            $program->description = $request->description;
            $program->status = $request->status;
            $program->save();

            $this->response['msg'] = "Program saved successfully";
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $program = ProgramPlaylist::find($id);
            if (!$program) throw new ApiStatusZeroException('Program not found');

            $program->delete();

            $this->response['msg'] = "Program deleted successfully";
            return response()->json($this->response);
        });
    }

    function videos(Request $request, $programPlaylistId)
    {
        return handleApiRequest(function () use ($request, $programPlaylistId) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $program = ProgramPlaylist::find($programPlaylistId);
            if (!$program) throw new ApiStatusZeroException('Program not found');

            $query = ProgramPlaylistVideo::where('program_playlist_id', $programPlaylistId)->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('video_id', 'like', '%' . $search . '%')
                        ->orWhere('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $videos = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => (int) $page,
                'per_page' => (int) $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => (int) ceil($numRows / $perPage),
                'list' => $videos,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function showVideo(Request $request, $programPlaylistId, $id)
    {
        return handleApiRequest(function () use ($request, $programPlaylistId, $id) {
            $program = ProgramPlaylist::find($programPlaylistId);
            if (!$program) throw new ApiStatusZeroException('Program not found');

            $video = ProgramPlaylistVideo::where('program_playlist_id', $programPlaylistId)->find($id);
            if (!$video) throw new ApiStatusZeroException('Video not found');

            $this->response['data'] = $video;
            return response()->json($this->response);
        });
    }

    function deleteVideo(Request $request, $programPlaylistId, $id)
    {
        return handleApiRequest(function () use ($programPlaylistId, $id) {
            $program = ProgramPlaylist::find($programPlaylistId);
            if (!$program) throw new ApiStatusZeroException('Program not found');

            $video = ProgramPlaylistVideo::where('program_playlist_id', $programPlaylistId)->find($id);
            if (!$video) throw new ApiStatusZeroException('Video not found');

            $video->delete();

            $this->response['msg'] = "Video deleted successfully";
            return response()->json($this->response);
        });
    }
}
