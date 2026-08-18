<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Download;

class WebDownloadController extends Controller
{
    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $categoryId = $request->category_id;
            $downloads = Download::with('downloadCategory')->where('download_category_id', $categoryId)->get();

            $this->response['data'] = $downloads;

            return response()->json($this->response);
        });
    }
}
