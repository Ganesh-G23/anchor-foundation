<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = News::orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status) {
                $query->where('status', $status);
            }

            $numRows = $query->count();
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
            $news = News::find($id);
            if (!$news) {
                throw new ApiStatusZeroException('News not found');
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
                'title' => 'required|max:255|unique:news,title,' . $request->id,
                'image' => 'nullable',
                'thumbnail_image' => 'nullable',
                'short_description' => 'nullable',
                'description' => 'nullable',
                'publish_date' => 'required|date',
                'category_ids' => 'required|array',
                'category_ids.*' => 'required|exists:news_categories,id',
                'tag_ids' => 'required|array',
                'tag_ids.*' => 'required|exists:news_tags,id',
                'author_id' => 'required|exists:news_authors,id',
                'seo_title' => 'nullable',
                'seo_description' => 'nullable',
                'seo_keywords' => 'nullable',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $news = News::find($id);
                if (!$news) {
                    throw new ApiStatusZeroException('News not found');
                }
            } else {
                $news = new News();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/news', 'news');
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $news->image = $image;
            }

            $thumbnailImage = $request->thumbnail_image;
            if ($thumbnailImage) {
                $moveRes = resizeAndMoveImage($thumbnailImage, 'uploads/news', 'news');
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $news->thumbnail_image = $thumbnailImage;
            }

            $news->title = $request->title;
            $news->slug = createSlug('news', $request->title, $id);
            $news->short_description = $request->short_description;
            $news->description = $request->description;
            $news->special_category_id = $request->special_category_id ?? 0;
            $news->popular_week = $request->popular_week ?? 0;
            $news->main_banner_news = $request->main_banner_news ?? 0;
            $news->publish_date = $request->publish_date;
            $news->alt_text = $request->alt_text ?? '';
            $news->source_image = $request->source_image ?? '';
            $news->seo_title = $request->seo_title;
            $news->seo_description = $request->seo_description;
            $news->seo_keywords = $request->seo_keywords;
            $news->status = $request->status;
            $news->save();

            if ($request->main_banner_news == 1) {
                News::where('id', '!=', $news->id)->update(['main_banner_news' => 0]);
            }

            $news->categories()->sync($request->category_ids);
            $news->tags()->sync($request->tag_ids);
            $news->authors()->sync($request->author_id);

            $this->response['msg'] = 'News saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $news = News::find($id);
            if (!$news) {
                throw new ApiStatusZeroException('News not found');
            }
            $news->delete();
            $this->response['msg'] = 'News deleted successfully';
            return response()->json($this->response);
        });
    }
}
