<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Http\Request;
use App\Models\Blogs;

class BlogController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = Blogs::with('categories')->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $totalPages = ceil($numRows / $perPage);
            $news = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $news,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $news = Blogs::find($id);
            if (!$news) {
                throw new ApiStatusZeroException('Blog not found');
            }

            $news->load('categories', 'tags');

            $this->response['data'] = $news;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required|max:255|unique:blogs,title,' . $request->id,
                'image' => 'nullable',
                'thumbnail_image' => 'nullable',
                'short_description' => 'nullable',
                'description' => 'nullable',
                'publish_date' => 'required|date',
                'category_ids' => 'required|array',
                'category_ids.*' => 'required|exists:blog_catgeories,id',
                'tag_ids' => 'required|array',
                'tag_ids.*' => 'required|exists:blogs_tags,id',
                'seo_title' => 'nullable',
                'seo_description' => 'nullable',
                'seo_keywords' => 'nullable',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $news = Blogs::find($id);
                if (!$news) {
                    throw new ApiStatusZeroException('Blog not found');
                }
            } else {
                $news = new Blogs();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/blog', 'blog');
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $news->image = $image;
            }

            $thumbnailImage = $request->thumbnail_image;
            if ($thumbnailImage) {
                $moveRes = resizeAndMoveImage($thumbnailImage, 'uploads/blog', 'blog');
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $news->thumbnail_image = $thumbnailImage;
            }

            $news->title = $request->title;
            $news->slug = createSlug('blogs', $request->title, $id);
            $news->short_description = $request->short_description;
            $news->description = $request->description;
            $news->special_category_id = $request->special_category_id;
            $news->publish_date = $request->publish_date;
            $news->seo_title = $request->seo_title;
            $news->seo_description = $request->seo_description;
            $news->seo_keywords = $request->seo_keywords;
            $news->status = $request->status;
            $news->save();

            $news->categories()->sync($request->category_ids);
            $news->tags()->sync($request->tag_ids);

            $this->response['msg'] = 'Blog saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $news = Blogs::find($id);
            if (!$news) {
                throw new ApiStatusZeroException('Blog not found');
            }
            $news->delete();
            $this->response['msg'] = 'Blog deleted successfully';
            return response()->json($this->response);
        });
    }
}
