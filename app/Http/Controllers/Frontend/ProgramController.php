<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\ProgramPlaylist;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    function programList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 10;
            $offset = ($page - 1) * $perPage;
            $search = $request->search ?? '';

            $query = ProgramPlaylist::where('status', 1)->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            $programs = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'total' => $query->count(),
                'total_pages' => ceil($query->count() / $perPage),
                'list' => $programs,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function programShow(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $program = ProgramPlaylist::where('status', 1)->find($id);
            if (!$program) throw new ApiStatusZeroException('Program not found');

            $program->load('videos');

            $this->response['data'] = $program;
            return response()->json($this->response);
        });
    }
}
