<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class WebTestimonialController extends Controller
{
    function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $testimonials = Testimonial::where('status', 1)->orderBy('sequence', 'asc')->orderBy('id', 'asc')->get();
            $this->response['data'] = $testimonials;
            return response()->json($this->response);
        });
    }
}
