<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Blog;
use App\Models\Books;
use App\Models\Gallery;
use App\Models\Video;
use App\Models\GreetingCard;
use App\Models\Cause;
use App\Models\Event;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        if (!$query) {
            return response()->json(['message' => 'No search query provided'], 400);
        }

        // Search across multiple tables
        $newsResults = News::where('title', 'LIKE', "%{$query}%")->orWhere('content', 'LIKE', "%{$query}%")->get();
        $blogResults = Blog::where('title', 'LIKE', "%{$query}%")->orWhere('content', 'LIKE', "%{$query}%")->get();
        $bookResults = Book::where('title', 'LIKE', "%{$query}%")->get();
        $causeResults = Cause::where('title', 'LIKE', "%{$query}%")->get();
        $imageResults = Gallery::where('title', 'LIKE', "%{$query}%")->get();
        $videoResults = Video::where('title', 'LIKE', "%{$query}%")->get();
        $cardResults = GreetingCard::where('title', 'LIKE', "%{$query}%")->get();

        return response()->json([
            'news' => $newsResults,
            'blogs' => $blogResults,
            'books' => $bookResults,
            'gallery' => $imageResults,
            'videos' =>  $videoResults,
            'cards' =>  $cardResults,
            'cause' =>  $causeResults,
        ]);
    }
}

