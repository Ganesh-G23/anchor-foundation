<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Exceptions\ApiStatusZeroException;

class WebBannerController extends Controller
{
    function bannerList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $banner = Banner::where('status', 1)->get();

            if (!$banner) {
                throw new ApiStatusZeroException("Banner not found!");
            }

            $this->response['data'] = $banner;
            return response()->json($this->response);
        });
    }
}
