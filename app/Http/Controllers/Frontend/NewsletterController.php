<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Newsletter;

class NewsletterController extends Controller
{
    function saveNewsletter(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required|email|unique:newsletters,email',
            ]);

            $newsletter = Newsletter::where('email', $request->email)->first();
            if ($newsletter) {
                $this->response['msg'] = 'You are already subscribed!';
                return response()->json($this->response);
            }
            $newsletter = Newsletter::create([
                'email' => $request->email,
            ]);
            $this->response['msg'] = 'Thank you for subscribing!';
            $this->response['data'] = $newsletter;
            return response()->json($this->response, 200);
        });
    }
}
