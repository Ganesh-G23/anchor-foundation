<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\NewsAuthor;
use Illuminate\Http\Request;

class NewsAuthorController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = NewsAuthor::orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status) {
                $query->where('status', $status);
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $authors = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $authors,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $author = NewsAuthor::find($id);
            if (!$author) throw new ApiStatusZeroException('Author not found');
            $this->response['data'] = $author;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required|max:255',
                'image' => 'nullable',
                'description' => 'nullable',
                'seo_title' => 'nullable',
                'seo_description' => 'nullable',
                'seo_keywords' => 'nullable',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $author = NewsAuthor::find($id);
                if (!$author) throw new ApiStatusZeroException('Author not found');
            } else {
                $author = new NewsAuthor();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = moveImage('uploads/temp', 'uploads/news/authors', $image);
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $author->image = $image;
            }

            $author->name = $request->name;
            $author->slug = createSlug('news_authors', $request->name, $id);
            $author->description = $request->description;
            $author->alt_text = $request->alt_text ?? '';
            $author->seo_title = $request->seo_title;
            $author->seo_description = $request->seo_description;
            $author->seo_keywords = $request->seo_keywords;
            $author->status = $request->status;
            $author->save();

            $this->response['msg'] = 'Author saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $author = NewsAuthor::find($id);
            if (!$author) throw new ApiStatusZeroException('Author not found');
            $author->delete();
            $this->response['msg'] = 'Author deleted successfully';
            return response()->json($this->response);
        });
    }
}
