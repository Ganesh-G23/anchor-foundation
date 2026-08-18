<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookPage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        return handleApiRequest(function () {

            $bannerBooks = Book::with(['categories', 'author'])
                ->where('show_on_banner', 1)
                ->where('status', 1)
                ->get();

            $bookCategories = BookCategory::with(['books' => function ($q) {
                $q->where('status', 1);
                $q->orderBy('created_at', 'desc');
                $q->limit(10);
            }, 'books.author'])
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->get();

            $this->response['data'] = [
                'banner_books' => $bannerBooks,
                'book_categories' => $bookCategories,
            ];

            return response()->json($this->response);
        });
    }

    function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $categorySlug = $request->category_slug;

            $books = Book::with(['categories', 'author'])
                ->where('status', 1)
                ->orderBy('created_at', 'desc');

            if ($search) {
                $books->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($categorySlug) {
                $books->whereHas('categories', function ($query) use ($categorySlug) {
                    $query->where('slug', $categorySlug);
                });
            }

            $total = $books->count();
            $books = $books->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'list' => $books,
                'category_slug' => $categorySlug,
                'category' => $categorySlug ? BookCategory::where('slug', $categorySlug)->first() : null,
            ];

            return response()->json($this->response);
        });
    }

    function get(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $limit = $request->limit ?? 1;
            $offset = $request->offset ?? 0;

            $book = Book::with(['categories', 'author'])
                ->withCount('pages')
                ->where('slug', $slug)
                ->where('status', 1)
                ->first();

            if (!$book) throw new ApiStatusZeroException('Book not found');

            $relatedBooks = Book::with(['categories', 'author'])
                ->where('status', 1)
                ->where('id', '!=', $book->id)
                ->whereHas('categories', function ($query) use ($book) {
                    $categoryIds = $book->categories->pluck('id')->toArray();
                    $query->whereIn('category_id', $categoryIds);
                })
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();

            $moreFromAuthor = Book::with(['categories', 'author'])
                ->where('status', 1)
                ->where('author_id', $book->author_id)
                ->where('id', '!=', $book->id)
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();

            $pages = BookPage::where('book_id', $book->id)
                ->orderBy('page_file', 'asc')
                ->offset($offset)
                ->limit($limit)
                ->get();

            $this->response['data']['book'] = $book;
            $this->response['data']['related_books'] = $relatedBooks;
            $this->response['data']['more_from_author'] = $moreFromAuthor;
            $this->response['data']['pages'] = $pages;
            $this->response['data']['total_pages'] = $book->pages_count;
            return response()->json($this->response);
        });
    }
}
