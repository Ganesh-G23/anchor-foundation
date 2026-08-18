<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blogs;
use App\Exceptions\ApiStatusZeroException;
use App\Models\BlogCatgeory;

class BlogController extends Controller
{
    // function index(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $page = $request->input('page', 1);
    //         $perPage = $request->input('per_page', 12);
    //         $offset = ($page - 1) * $perPage;
    //         $sort = $request->sort ?? '';
    //         $categoryIds = $request->category_ids ?? [];
    //         $tagIds = $request->tag_ids ?? [];

    //         $query = Blogs::with(['categories', 'tags'])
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

    public function index(Request $request)
    {
        return handleApiRequest(function () {
            $blogs = Blogs::where('status', 1)
                ->whereDate('publish_date', '<=', now())
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $categories = BlogCatgeory::where('status', 1)
                ->where('show_on_home', 1)
                ->limit(5)
                ->get();

            $categoriesblog = BlogCatgeory::with(['blog' => function ($q) {
                $q->where('status', 1)
                    ->whereDate('publish_date', '<=', now())
                    ->orderBy('created_at', 'desc');
            }])
                ->limit(4)
                ->get();

            $this->response['data'] = [
                'blogs' => $blogs,
                'categories' => $categories,
                'categoriesblog' => $categoriesblog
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
            $search = $request->input('search');

            $query = Blogs::with(['categories', 'tags'])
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
            $blogs = $query->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'list' => $blogs,
            ];

            return response()->json($this->response);
        });
    }

    function get(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $blogs = Blogs::where('status', 1)->whereDate('publish_date', '<=', now())->where('slug', $slug)->first();
            if (!$blogs) throw new ApiStatusZeroException('Blog not found');

            $blogs->load('categories', 'tags');

            $relatedblogs = Blogs::where('status', 1)
                ->whereDate('publish_date', '<=', now())
                ->whereHas('categories', function ($query) use ($blogs) {
                    $categoryIds = $blogs->categories->pluck('id')->toArray();
                    $query->whereIn('category_id', $categoryIds);
                })
                ->where('id', '!=', $blogs->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $popularblogs = Blogs::where('status', 1)
                ->whereDate('publish_date', '<=', now())
                ->whereHas('categories', function ($query) use ($blogs) {
                    $categoryIds = $blogs->categories->pluck('id')->toArray();
                    $query->whereIn('category_id', $categoryIds);
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $latestblogs = Blogs::where('status', 1)
                ->whereDate('publish_date', '<=', now())
                ->whereHas('categories', function ($query) use ($blogs) {
                    $categoryIds = $blogs->categories->pluck('id')->toArray();
                    $query->whereIn('category_id', $categoryIds);
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $this->response['data']['blogs'] = $blogs;
            $this->response['data']['bottom_list'] = [
                [
                    'label' => 'Related blogs',
                    'posts' => $relatedblogs
                ],
                // [
                //     'label' => 'Popular blogs',
                //     'posts' => $popularblogs
                // ],
                // [
                //     'label' => 'Latest blogs',
                //     'posts' => $latestblogs
                // ]
            ];

            return response()->json($this->response);
        });
    }
}
