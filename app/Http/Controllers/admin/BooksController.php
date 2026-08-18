<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BooksController extends Controller
{
    /**
     * Display a listing of the books.
     */
   public function index()
    {
        $books = Books::all();
        return response()->json([
            'status' => true,
            'data' => $books
        ]);
    }

    /**
     * Show the form for creating a new book.
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'book' => 'nullable|file|mimes:pdf|max:10240', // Max 10 MB
        'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Max 5 MB
        'cost' => 'required|numeric',
        'page_count' => 'required|integer',
        'category' => 'required|string|max:255',
        'author' => 'required|string|max:255'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    $posterName = null;
    $bookName = null;

    // Handle Poster Upload & Resizing
    if ($request->hasFile('poster')) {
        $poster = $request->file('poster');
        $posterName = time() . '_' . $poster->getClientOriginalName();
        $posterPath = public_path('uploads/books/poster/');

        // Ensure the directory exists
        if (!File::exists($posterPath)) {
            File::makeDirectory($posterPath, 0777, true, true);
        }

        // Resize and save using Intervention Image
        $manager = new ImageManager(new Driver());
        $image = $manager->read($poster->getRealPath())->cover(280, 300);
        $image->save($posterPath . $posterName);
    }

    // Handle Book Upload
    if ($request->hasFile('book')) {
        $book = $request->file('book');
        $bookName = time() . '_' . $book->getClientOriginalName();
        $bookPath = public_path('uploads/books/book/');

        // Ensure the directory exists
        if (!File::exists($bookPath)) {
            File::makeDirectory($bookPath, 0777, true, true);
        }

        $book->move($bookPath, $bookName);
    }

    // Save to Database
    $model = new Books();
    $model->title = $request->title;
    $model->description = $request->description;
    $model->author = $request->author;
    $model->category = $request->category;
    $model->cost = $request->cost;
    $model->page_count = $request->page_count;
    $model->poster_path = $posterName ? 'uploads/books/poster/' . $posterName : null;
    $model->book_path = $bookName ? 'uploads/books/book/' . $bookName : null;

    $model->save();

    return response()->json([
        'status' => true,
        'message' => 'Book created successfully',
        'data' => $model
    ], 201);
}


    public function show($id)
    {
         $book = Books::find($id);

                 if($book == null){
            return response()->json([
                'status' => false,
                'message' => 'Book not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $book
        ]);
    }
    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book)
    {
       
    }

    /**
     * Update the specified book in storage.
     */
public function update(Request $request, $id)
    {
        $book = Books::findOrFail($id);

        // Validate the request
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'cost' => 'required|numeric',
            'page_count' => 'required|integer',
            'book' => 'nullable|file|mimes:pdf|max:20480', // 20MB max
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // 2MB max
        ]);

        // Handle the book file upload
        if ($request->hasFile('book')) {
            // Delete old book file
            if ($book->book_path) {
                Storage::disk('public')->delete($book->book_path);
            }
            $bookFile = $request->file('book');
            $bookFileName = time() . '_' . $bookFile->getClientOriginalName();
            $bookFilePath = public_path('uploads/books/book/');
            $bookFile->move($bookFilePath, $bookFileName);
            $book->book_path = 'uploads/books/book/' . $bookFileName;
        }

        // Handle the poster file upload
        if ($request->hasFile('poster')) {
            // Delete old poster file
            if ($book->poster_path) {
                Storage::disk('public')->delete($book->poster_path);
            }
            $posterFile = $request->file('poster');
            $posterFileName = time() . '_' . $posterFile->getClientOriginalName();
            $posterFilePath = public_path('uploads/books/poster/');
            $posterFile->move($posterFilePath, $posterFileName);
            $book->poster_path = 'uploads/books/poster/' . $posterFileName;
        }

        // Update book details
        $book->title = $request->title;
        $book->description = $request->description;
        $book->author = $request->author;
        $book->category = $request->category;
        $book->cost = $request->cost;
        $book->page_count = $request->page_count;
        $book->save();

        return response()->json([
            'status' => true,
            'message' => 'Book updated successfully',
            'data' => $book
        ]);
    }

public function destroy($id)
{
    $book = Books::findOrFail($id);

    // Delete book file
    if ($book->book_path) {
        $bookFilePath = public_path($book->book_path);
        if (file_exists($bookFilePath)) {
            unlink($bookFilePath);
        }
    }

    // Delete poster file
    if ($book->poster_path) {
        $posterFilePath = public_path($book->poster_path);
        if (file_exists($posterFilePath)) {
            unlink($posterFilePath);
        }
    }

    // Delete the book record from the database
    $book->delete();

    return response()->json([
        'status' => true,
        'message' => 'Book deleted successfully'
    ]);
}

}