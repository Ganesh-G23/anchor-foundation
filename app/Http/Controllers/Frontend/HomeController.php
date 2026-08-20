<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\Banner;
use App\Models\CauseApplication;
use App\Models\CauseApplicationStatus;
use App\Models\Event;
use App\Models\OurInitiative;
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

            $testimonials = Testimonial::where('status', 1)->orderBy('sequence', 'asc')->orderBy('id', 'asc')->limit(3)->get();

            $events = Event::where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
            $partners = Partner::where('status', 1)->orderBy('sequence', 'asc')->orderBy('id', 'asc')->get();

            $homeInitiatives = OurInitiative::where('home_slider_initiative', 1)
                ->where('status', 1)
                ->orderBy('id', 'desc')
                ->limit(2)
                ->get();

            if ($homeInitiatives->count() < 2) {
                $existingIds = $homeInitiatives->pluck('id');
                $moreInitiatives = OurInitiative::where('initiative_status', 1)
                    ->where('status', 1)
                    ->whereNotIn('id', $existingIds)
                    ->orderBy('id', 'desc')
                    ->limit(2 - $homeInitiatives->count())
                    ->get();
                $homeInitiatives = $homeInitiatives->concat($moreInitiatives);
            }

            $data['banners'] = $banners;
            // $data['causes'] = $causes;
            // $data['partners'] = $partners;
            $data['testimonials'] = $testimonials;
            $data['events'] = $events;
            $data['partners'] = $partners;
            $data['initiatives'] = $homeInitiatives;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }
}
