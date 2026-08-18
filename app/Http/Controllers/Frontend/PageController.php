<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pages;
use App\Exceptions\ApiStatusZeroException;

class PageController extends Controller
{
    function getPages(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $code = $request->get('code');

            $pages = Pages::where('code', $code)->first();

            if (!$pages) {
                throw new ApiStatusZeroException("Page not found!");
            }

            $this->response['data'] = $pages;
            return response()->json($this->response);
        });
    }

    
}
