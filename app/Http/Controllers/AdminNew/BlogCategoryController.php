<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\BlogCatgeory;

class BlogCategoryController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = BlogCatgeory::orderBy('created_at', 'desc');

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
            $categories = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $categories,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $category = BlogCatgeory::find($id);
            if (!$category) throw new ApiStatusZeroException('Category not found');
            $this->response['data'] = $category;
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
                $category = BlogCatgeory::find($id);
                if (!$category) throw new ApiStatusZeroException('Category not found');
            } else {
                $category = new BlogCatgeory();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = moveImage('uploads/temp', 'uploads/blog/categories', $image);
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $category->image = $image;
            }

            $category->name = $request->name;
            $category->slug = createSlug('blog_catgeories', $request->name, $id);
            $category->description = $request->description;
            $category->show_on_home = $request->show_on_home;
            $category->seo_title = $request->seo_title;
            $category->seo_description = $request->seo_description;
            $category->seo_keywords = $request->seo_keywords;
            $category->status = $request->status;
            $category->save();

            $this->response['msg'] = 'Category saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $category = BlogCatgeory::find($id);
            if (!$category) throw new ApiStatusZeroException('Category not found');
            $category->delete();
            $this->response['msg'] = 'Category deleted successfully';
            return response()->json($this->response);
        });
    }
}
