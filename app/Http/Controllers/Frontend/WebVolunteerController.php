<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\Volunteer;
use App\Models\VolunteerEnquiry;
use Carbon\Carbon;

class WebVolunteerController extends Controller
{
    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;

            $query = Volunteer::select('id', 'title', 'designation','slug', 'image', 'facebook_url', 'share_url', 'linkedin_url', 'google_url')->where('status', 1)
                ->orderBy('created_at', 'desc');

            $total = $query->count();
            $blogs = $query->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'list' => $blogs,
            ];

            return response()->json($this->response);
        });
    }

    function get(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $volunteer = Volunteer::where('slug', $slug)->first();
            $dateOfBirth = $volunteer->dob;
            $volunteer->age = Carbon::parse($dateOfBirth)->age;

            if (!$volunteer) {
                throw new ApiStatusZeroException("Volunteer not found!");
            }

            $this->response['data'] = $volunteer;
            return response()->json($this->response);
        });
    }

    function enquiry(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
            ]);

            $enquiry = new VolunteerEnquiry();
            $enquiry->name = $request->name;
            $enquiry->email = $request->email;
            $enquiry->phone = $request->phone;
            $enquiry->address = $request->address;
            $enquiry->experience = $request->experience;
            $enquiry->project_type_id = $request->project_type_id;
            $enquiry->preferred_time = $request->preferred_time;
            $enquiry->state = $request->state;
            $enquiry->country_code_id = $request->country_code_id;
            $enquiry->country = $request->country;
            $enquiry->pincode = $request->pincode;
            $enquiry->about_yourself = $request->about_yourself;
            $enquiry->save();

            $this->response['msg'] = 'Enquiry submitted successfully';
            return response()->json($this->response);
        });
    }
}
