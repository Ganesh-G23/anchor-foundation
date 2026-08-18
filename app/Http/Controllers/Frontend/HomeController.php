<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\Banner;
use App\Models\CauseApplication;
use App\Models\CauseApplicationStatus;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Testimonial;

class HomeController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $banners = Banner::with('bannerType')->where('status', 1)->orderBy('sequence', 'asc')->get();

            // $causes = CauseApplication::with('causeApplicationCategories.causeCategory')
            //     ->where('show_on_home', 1)
            //     ->where('cause_application_status_id', CauseApplicationStatus::APPROVED)
            //     ->orderBy('id', 'desc')
            //     ->get();

            // $partners = Partner::where('status', 1)->orderBy('id', 'desc')->get();

            $testimonials = Testimonial::where('status', 1)->orderBy('id', 'desc')->limit(3)->get();

            $events = Event::where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
            $partners = Partner::where('status', 1)->orderBy('id', 'desc')->get();

            $data['banners'] = $banners;
            // $data['causes'] = $causes;
            // $data['partners'] = $partners;
            $data['testimonials'] = $testimonials;
            $data['events'] = $events;
            $data['partners'] = $partners;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }
}
