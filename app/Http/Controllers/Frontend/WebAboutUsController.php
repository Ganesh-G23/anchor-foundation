<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Models\Founder;
use App\Models\Member;
use App\Models\Partner;
use App\Models\Volunteer;
use App\Exceptions\ApiStatusZeroException;
use App\Models\Testimonial;
use App\Models\Blogs;
use App\Models\CauseCategory;

class WebAboutUsController extends Controller
{
    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            // $causeCategories = CauseCategory::select('id', 'name', 'icon', 'description')->where('show_on_home', 1)->get();
            $aboutus = AboutUs::where('status', 1)->first();
            // $partners = Partner::where('status', 1)->orderBy('sequence', 'asc')->get();
            // $volunteers = Volunteer::where('status', 1)->get();
            // $testimonials = Testimonial::where('status', 1)->orderBy('sequence', 'asc')->get();
            // $blogs = Blogs::where('status', 1)->orderBy('created_at', 'desc')->limit(3)->get();

            // $data['categories'] = $causeCategories;
            $data['aboutus'] = $aboutus;
            // $data['partners'] = $partners;
            // $data['volunteers'] = $volunteers;
            // $data['testimonials'] = $testimonials;
            // $data['blogs'] = $blogs;

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    public function founder(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $founder = Founder::find(1);
            $this->response['data'] = $founder;
            return response()->json($this->response);
        });
    }

    public function members(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $members = Member::where('status', 1)->get();
            $this->response['data'] = $members;
            return response()->json($this->response);
        });
    }

    public function getMembers(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $members = Member::find($id);
            if (!$members) throw new ApiStatusZeroException('Members not found');
            $this->response['data'] = $members;
            return response()->json($this->response);
        });
    }

    
}
