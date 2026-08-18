<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactDetails;
use App\Models\ContactEnquiry;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactEnquiryAdminMail;
use App\Mail\ContactEnquiryVisitorMail;
use App\Models\User;

class ContactEnquiryController extends Controller
{
    function contactDetails(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $contactus = ContactDetails::find(1);
            if (!$contactus) {
                throw new ApiStatusZeroException("Detail not found!");
            }

            $this->response['data'] = $contactus;
            return response()->json($this->response);
        });
    }

    function contactDetailList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $contactDetails = ContactDetails::get();

            $this->response['data'] = [
                'list' => $contactDetails,
            ];
            return response()->json($this->response);
        });
    }

    function saveContactEnquiry(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required',
                'email' => 'required',
                'phone' => 'required',
                'message' => 'required',
            ]);

            $id = $request->post('id');
            $contactenquiry = new ContactEnquiry();

            $contactenquiry->name = $request->post('name');
            $contactenquiry->email = $request->post('email');
            $contactenquiry->phone = $request->post('phone');
            $contactenquiry->message = $request->post('message');
            $contactenquiry->save();

            // Send confirmation email to visitor
            Mail::send(new ContactEnquiryVisitorMail($contactenquiry));

            // Send notification email to all admins
            $admins = User::where('status', 1)->get();
            foreach ($admins as $admin) {
                Mail::send(new ContactEnquiryAdminMail(
                    $contactenquiry,
                    $admin->email,
                    $admin->name
                ));
            }

            $this->response['msg'] = 'Thank you for your enquiry. We have received your message and will get back to you shortly.';
            return response()->json($this->response);
        });
    }
}
