<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Support\Facades\Storage;
use App\Models\VolunteerEnquiry;
use App\Models\Volunteer;
use App\Models\VolunteerPage;

class VolunteerController extends Controller
{
    function volunteerList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = Volunteer::orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('email', 'like', '%' . $search . '%');
                    $query->orWhere('phone', 'like', '%' . $search . '%');
                    $query->orWhere('designation', 'like', '%' . $search . '%');
                });
            }

            if ($status) {
                $query->where('status', $status);
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $news = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $news,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function volunteerEnquiryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;

            $query = VolunteerEnquiry::orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('email', 'like', '%' . $search . '%');
                    $query->orWhere('phone', 'like', '%' . $search . '%');
                    $query->orWhere('address', 'like', '%' . $search . '%');
                    $query->orWhere('experience', 'like', '%' . $search . '%');
                    $query->orWhere('project_type_id', 'like', '%' . $search . '%');
                    $query->orWhere('preferred_time', 'like', '%' . $search . '%');
                    $query->orWhere('state', 'like', '%' . $search . '%');
                    $query->orWhere('country', 'like', '%' . $search . '%');
                    $query->orWhere('pincode', 'like', '%' . $search . '%');
                    $query->orWhere('about_yourself', 'like', '%' . $search . '%');
                });
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function volunteerSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'designation' => 'required',
                'phone' => 'required',
                'email' => 'required',
                'address' => 'required',
                'dob' => 'required',
                'status' => 'required',
            ]);

            $id = $request->post('id');
            $title = $request->post('title');
            $designation = $request->post('designation');
            $phone = $request->post('phone');
            $image = $request->post('image');
            $email = $request->post('email');
            $address = $request->post('address');
            $education = $request->post('education');
            $description1 = $request->post('description1');
            $dob = $request->post('dob');
            $skills = $request->post('skills');
            $skill_desc = $request->post('skill_desc');
            $facebook_url = $request->post('facebook_url');
            $share_url = $request->post('share_url');
            $linkedin_url = $request->post('linkedin_url');
            $google_url = $request->post('google_url');
            $status = $request->post('status');

            if ($id) {
                $volunteer = Volunteer::find($id);
                if (!$volunteer) throw new ApiStatusZeroException('Volunteer not found');
            } else {
                $volunteer = new Volunteer();
            }
            if ($image) {
                $moveRes = moveImage('uploads/temp', 'uploads/volunteer', $image);
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $volunteer->image = $image;
            }
            $volunteer->title = $title;
            $volunteer->slug = createSlug('volunteers', $request->title, $id);
            $volunteer->designation = $designation;
            $volunteer->phone = $phone;
            $volunteer->email = $email;
            $volunteer->address = $address;
            $volunteer->education = $education ?? '';
            $volunteer->description1 = $description1 ?? '';
            $volunteer->dob = $dob;
            $volunteer->skills = $skills;
            $volunteer->skill_desc = $skill_desc ?? '';
            $volunteer->facebook_url = $facebook_url ?? '';
            $volunteer->share_url = $share_url ?? '';
            $volunteer->linkedin_url = $linkedin_url ?? '';
            $volunteer->google_url = $google_url ?? '';
            $volunteer->status = $status ?? 1;
            $volunteer->save();

            $this->response['msg'] = 'Volunteer saved successfully';
            return response()->json($this->response);
        });
    }

    function getVolunteer(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $pages = Volunteer::where('id', $id)->first();

            if (!$pages) {
                throw new ApiStatusZeroException("Volunteer not found!");
            }

            $this->response['data'] = $pages;
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $news = Volunteer::find($id);
            if (!$news) throw new ApiStatusZeroException('Volunteer not found');
            $news->delete();
            $this->response['msg'] = 'Volunteer deleted successfully';
            return response()->json($this->response);
        });
    }

    function getVolunteerEnquiry(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $enquiry = VolunteerEnquiry::where('id', $id)->first();

            if (!$enquiry) {
                throw new ApiStatusZeroException("Volunteer enquiry not found!");
            }

            $this->response['data'] = $enquiry;
            return response()->json($this->response);
        });
    }

    function deleteVolunteerEnquiry(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $enquiry = VolunteerEnquiry::find($id);
            if (!$enquiry) throw new ApiStatusZeroException('Volunteer enquiry not found');
            $enquiry->delete();
            $this->response['msg'] = 'Volunteer enquiry deleted successfully';
            return response()->json($this->response);
        });
    }

    function getVolunteerPage(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $volunteerPage = VolunteerPage::get();
            if (!$volunteerPage) {
                throw new ApiStatusZeroException("Volunteer page not found!");
            }
            $this->response['data'] = $volunteerPage;
            return response()->json($this->response);
        });
    }

    function saveVolunteerPage(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'image' => 'required',
                'email' => 'required',
                'phone' => 'required',
            ]);

            $title = $request->post('title');
            $subtitle = $request->post('subtitle');
            $description = $request->post('description');
            $email = $request->post('email');
            $phone = $request->post('phone');

            $volunteerPage = VolunteerPage::first();
            if (!$volunteerPage) $volunteerPage = new VolunteerPage();

            $image = $request->image;
            if ($image) {
                $moveRes = moveImage('uploads/temp', 'uploads/volunteerpage', $image);
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $volunteerPage->image = $image;
            }

            $volunteerPage->title = $title;
            $volunteerPage->subtitle = $subtitle ?? '';
            $volunteerPage->description = $description ?? '';
            $volunteerPage->email = $email;
            $volunteerPage->phone = $phone;
            $volunteerPage->save();

            $this->response['msg'] = "Volunteer Page Data Updated!";
            return response()->json($this->response);
        });
    }
}
