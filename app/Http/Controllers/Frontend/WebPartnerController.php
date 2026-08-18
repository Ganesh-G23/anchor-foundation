<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;

class WebPartnerController extends Controller
{
    function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $partners = Partner::where('status', 1)->get();
            $this->response['data'] = $partners;
            return response()->json($this->response);
        });
    }
}
