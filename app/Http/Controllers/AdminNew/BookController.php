<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = Book::with(['author', 'categories', 'tags'])->orderBy('created_at', 'desc');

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
            $books = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $books,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $book = Book::with(['author', 'categories', 'tags'])->find($id);
            if (!$book) throw new ApiStatusZeroException('Book not found');

            $this->response['data'] = $book;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required|max:255',
                'image' => 'required',
                'show_on_banner' => 'required|in:0,1',
                'description' => 'nullable',
                'author_id' => 'required|exists:book_authors,id',
                'category_ids' => 'required|array',
                'category_ids.*' => 'required|exists:book_categories,id',
                'tag_ids' => 'nullable|array',
                'tag_ids.*' => 'required|exists:book_tags,id',
                'pdf_file' => 'required',
                'seo_title' => 'nullable|max:255',
                'seo_description' => 'nullable',
                'seo_keywords' => 'nullable|max:255',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $book = Book::find($id);
                if (!$book) throw new ApiStatusZeroException('Book not found');
            } else {
                $book = new Book();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/books', 'book');
                if (!$moveRes['success']) {
                    throw ValidationException::withMessages([
                        'image' => [$moveRes['error']],
                    ]);
                }
                $book->image = $image;
            }

            $pdfFile = $request->pdf_file;
            if ($pdfFile) {
                $moveRes = moveImage('uploads/temp', 'uploads/books/pdf', $pdfFile);
                if (!$moveRes['success']) {
                    throw ValidationException::withMessages([
                        "pdf_file" => [$moveRes['error']],
                    ]);
                }
                $book->pdf_file = $pdfFile;
            }

            $book->title = $request->title;
            $book->slug = createSlug('books', $request->title, $id);
            $book->show_on_banner = $request->show_on_banner;
            $book->description = $request->description;
            $book->show_on_banner = $request->show_on_banner;
            $book->author_id = $request->author_id;
            $book->seo_title = $request->seo_title;
            $book->seo_description = $request->seo_description;
            $book->seo_keywords = $request->seo_keywords;
            $book->status = $request->status;
            $book->save();

            $book->categories()->sync($request->category_ids);
            if ($request->tag_ids) {
                $book->tags()->sync($request->tag_ids);
            }

            $this->response['msg'] = 'Book saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $book = Book::find($id);
            if (!$book) throw new ApiStatusZeroException('Book not found');
            $book->delete();
            $this->response['msg'] = 'Book deleted successfully';
            return response()->json($this->response);
        });
    }
}

