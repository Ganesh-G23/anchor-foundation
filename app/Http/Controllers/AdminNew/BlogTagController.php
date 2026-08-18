<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\BlogsTag;

class BlogTagController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = BlogsTag::orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $totalPages = ceil($numRows / $perPage);
            $tags = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $tags,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $tag = BlogsTag::find($id);
            if (!$tag) throw new ApiStatusZeroException('Tag not found');
            $this->response['data'] = $tag;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required|max:255',
                'description' => 'nullable',
                'seo_title' => 'nullable',
                'seo_description' => 'nullable',
                'seo_keywords' => 'nullable',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $tag = BlogsTag::find($id);
                if (!$tag) throw new ApiStatusZeroException('Tag not found');
            } else {
                $tag = new BlogsTag();
            }

            $tag->name = $request->name;
            $tag->slug = createSlug('blogs_tags', $request->name, $id);
            $tag->description = $request->description;
            $tag->seo_title = $request->seo_title;
            $tag->seo_description = $request->seo_description;
            $tag->seo_keywords = $request->seo_keywords;
            $tag->status = $request->status;
            $tag->save();

            $this->response['msg'] = 'Tag saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $tag = BlogsTag::find($id);
            if (!$tag) throw new ApiStatusZeroException('Tag not found');
            $tag->delete();
            $this->response['msg'] = 'Tag deleted successfully';
            return response()->json($this->response);
        });
    }
}
