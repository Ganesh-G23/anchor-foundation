<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategoryMap;
use App\Models\NewsCategory;
use App\Models\NewsTag;
use App\Models\SpecialCategory;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        return handleApiRequest(function () {
            $main_news = News::with('categories')->where('main_banner_news', 1)->where('status', 1)->whereDate('publish_date', '<=', now())->first();

            $popular_week_news = News::where('popular_week', 1)->where('status', 1)->whereDate('publish_date', '<=', now())->latest()->limit(5)->get();

            $relatednews = collect();

            if ($main_news) {
                $categoryIds = $main_news->categories->pluck('id');

                $relatednews = News::where('status', 1)
                    ->whereDate('publish_date', '<=', now())
                    ->whereHas('categories', function ($query) use ($categoryIds) {
                        $query->whereIn('category_id', $categoryIds);
                    })
                    ->where('id', '!=', $main_news->id)
                    ->latest()
                    ->limit(5)
                    ->get();
            }

            $recentNews = News::where('status', 1)->whereDate('publish_date', '<=', now())->latest()->limit(8)->get();

            $specialCategoryNews = SpecialCategory::with([
                'news' => function ($q) {
                    $q->limit(8);
                    $q->where('status', 1);
                },
            ])->get();

            $this->response['data'] = [
                'main_news' => $main_news,
                'popular_week_news' => $popular_week_news,
                'recent_news' => $recentNews,
                'bottom_list' => $specialCategoryNews,
                'related_news' => $relatednews,
            ];

            return response()->json($this->response);
        });
    }

    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $categorySlug = $request->category_slug;
            $tagSlug = $request->tag_slug;
            $special_category = $request->input('special_category');
            $type = $request->input('type');
            $search = $request->input('search');

            $query = News::with(['categories', 'tags'])
                ->where('status', 1)
                ->whereDate('publish_date', '<=', now())
                ->orderBy('created_at', 'desc');

            if ($categorySlug) {
                $query->whereHas('categories', function ($query) use ($categorySlug) {
                    $query->where('slug', $categorySlug);
                });
            }

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('short_description', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($tagSlug) {
                $query->whereHas('tags', function ($query) use ($tagSlug) {
                    $query->where('slug', $tagSlug);
                });
            }

            if (!empty($special_category)) {
                $query->where('special_category_id', $special_category);
            }

            $total = $query->count();
            $news = $query->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'list' => $news,
            ];

            return response()->json($this->response);
        });
    }

    function get(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $news = News::where('status', 1)->whereDate('publish_date', '<=', now())->where('slug', $slug)->first();
            if (!$news) {
                throw new ApiStatusZeroException('News not found');
            }

            $news->load('categories', 'tags');

            $relatednews = News::where('status', 1)
                ->whereDate('publish_date', '<=', now())
                ->whereHas('categories', function ($query) use ($news) {
                    $categoryIds = $news->categories->pluck('id')->toArray();
                    $query->whereIn('category_id', $categoryIds);
                })
                ->where('id', '!=', $news->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $specialCategoryNews = SpecialCategory::with([
                'news' => function ($q) {
                    $q->limit(8);
                    $q->where('status', 1);
                },
            ])->get();

            $this->response['data'] = [
                'news' => $news,
                'related_news' => $relatednews,
                'bottom_list' => $specialCategoryNews,
            ];

            return response()->json($this->response);
        });
    }

    // function index(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $page = $request->input('page', 1);
    //         $perPage = $request->input('per_page', 12);
    //         $offset = ($page - 1) * $perPage;
    //         $sort = $request->sort ?? '';
    //         $categoryIds = $request->category_ids ?? [];
    //         $tagIds = $request->tag_ids ?? [];

    //         $query = News::with(['categories', 'tags'])
    //             ->where('status', 1)
    //             ->whereDate('publish_date', '<=', now())
    //             ->orderBy('created_at', 'desc');

    //         if ($sort == 'latest') {
    //             $query->orderBy('created_at', 'desc');
    //         } else if ($sort == 'oldest') {
    //             $query->orderBy('created_at', 'asc');
    //         }

    //         if ($categoryIds) {
    //             $query->whereHas('categories', function ($query) use ($categoryIds) {
    //                 $query->whereIn('categories.id', $categoryIds);
    //             });
    //         }

    //         if ($tagIds) {
    //             $query->whereHas('tags', function ($query) use ($tagIds) {
    //                 $query->whereIn('tags.id', $tagIds);
    //             });
    //         }

    //         $numRows = $query->count();
    //         $totalPages = ceil($numRows / $perPage);
    //         $news = $query->offset($offset)->limit($perPage)->get();

    //         $data = [
    //             'page' => $page,
    //             'per_page' => $perPage,
    //             'total' => $numRows,
    //             'total_pages' => $totalPages,
    //             'list' => $news,
    //         ];

    //         $this->response['data'] = $data;
    //         return response()->json($this->response);
    //     });
    // }
}
