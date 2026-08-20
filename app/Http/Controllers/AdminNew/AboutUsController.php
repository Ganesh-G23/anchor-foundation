<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Models\Founder;
use App\Models\Member;
use App\Exceptions\ApiStatusZeroException;

class AboutUsController extends Controller
{
    function aboutUsSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'description' => 'required',
                'title1' => 'required',
                'description1' => 'required',
                'title2' => 'required',
                'description2' => 'required',
            ]);

            $title = $request->post('title');
            $description = $request->post('description');
            $title1 = $request->post('title1');
            $description1 = $request->post('description1');
            $title2 = $request->post('title2');
            $description2 = $request->post('description2');
            $status = $request->post('status');

            $aboutUs = AboutUs::first();
            if (!$aboutUs) $aboutUs = new AboutUs();

            $aboutUs->title = $title;
            $aboutUs->description = $description;
            $aboutUs->title1 = $title1;
            $aboutUs->description1 = $description1;
            $aboutUs->title2 = $title2;
            $aboutUs->description2 = $description2;
            $aboutUs->status = $status ?? 1;
            $aboutUs->save();

            $this->response['msg'] = "About Us Data Updated!";
            return response()->json($this->response);
        });
    }


    function getAboutUs(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $aboutUs = AboutUs::find(1);

            if (!$aboutUs) {
                throw new ApiStatusZeroException("About Us not found!");
            }

            $this->response['data'] = $aboutUs;
            return response()->json($this->response);
        });
    }

    function founderSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required',
                'image' => 'required',
                'description' => 'required',
            ]);

            $name = $request->post('name');
            $image = $request->post('image');
            $description = $request->post('description');
            $image = $request->image;
            $email = $request->post('email');
            $phone = $request->post('phone');
            $designation = $request->post('designation');
            $instagram_url = $request->post('instagram_url');
            $linkedin_url = $request->post('linkedin_url');
            $facebook_url = $request->post('facebook_url');
            $twitter_url = $request->post('twitter_url');
            $founder = Founder::first();
            if (!$founder) $founder = new Founder();

            $founder->name = $name;
            $founder->description = $description;
            $founder->email = $email;
            $founder->phone = $phone;
            $founder->designation = $designation;
            $founder->instagram_url = $instagram_url;
            $founder->linkedin_url = $linkedin_url;
            $founder->facebook_url = $facebook_url;
            $founder->twitter_url = $twitter_url;
            $founder->status = 1;
           
            if($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/founders', 'founder');
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $founder->image = $image;
            }
            $founder->save();

            $this->response['msg'] = "Founder Data Updated!";
            return response()->json($this->response);
        });
    }


    function getFounder(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $founder = Founder::find(1);

            if (!$founder) {
                throw new ApiStatusZeroException("Founder not found!");
            }

            $this->response['data'] = $founder;
            return response()->json($this->response);
        });
    }

    function membersSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required',
                'designation' => 'required',
                'short_desc' => 'required',
                'image' => 'required|string',
                'email' => 'nullable',
                'phone' => 'nullable',
                'instagram_url' => 'nullable',
                'linkedin_url' => 'nullable',
                'facebook_url' => 'nullable',
                'twitter_url' => 'nullable',
            ]);

            $id = $request->post('id');
            $name = $request->post('name');
            $image = $request->post('image');
            $short_desc = $request->post('short_desc');
            $designation = $request->post('designation');
            $status = $request->post('status');
            $email = $request->post('email');
            $phone = $request->post('phone');
            $instagram_url = $request->post('instagram_url');
            $linkedin_url = $request->post('linkedin_url');
            $facebook_url = $request->post('facebook_url');
            $twitter_url = $request->post('twitter_url');
            $id = $request->id;
            if ($id) {
                $members = Member::find($id);
                if (!$members) {
                    throw new ApiStatusZeroException('Members not found');
                }
            } else {
                $members = new Member();
            }
            $members->name = $name;
            $members->designation = $designation;
            $members->short_desc = $short_desc;
            $members->status = $status;
            $members->email = $email;
            $members->phone = $phone;
            $members->instagram_url = $instagram_url;
            $members->linkedin_url = $linkedin_url;
            $members->facebook_url = $facebook_url;
            $members->twitter_url = $twitter_url;
            if($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/members', 'member');
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $members->image = $image;
            }
            $members->save();

            $this->response['msg'] = "Members Data Updated!";
            return response()->json($this->response);
        });
    }


    function getMembers(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $members = Member::find($id);
            if (!$members) throw new ApiStatusZeroException('Members not found');
            $this->response['data'] = $members;
            return response()->json($this->response);
        });
    }

    function membersList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $members = Member::get();
            $this->response['data'] = $members;
            return response()->json($this->response);
        });
    }

    function deleteMembers(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $member = Member::find($id);
            $member->delete();
            $this->response['msg'] = "Members Data Deleted!";
            return response()->json($this->response);
        });
    }
}
