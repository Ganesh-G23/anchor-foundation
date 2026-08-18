<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Newsletter;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    public function index()
    {
        $news = Newsletter::orderBy('created_at', 'desc')->get();
        return response()->json([
            'status' => true,
            'subscription' => $news
        ]);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletters,email',
            'phone' => 'required|string|min:10|max:15',
            'whatsapp_consent' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $newsletter = Newsletter::create([
            'email' => $request->email,
            'phone' => $request->phone,
            'whatsapp_consent' => $request->whatsapp_consent,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Thank you for subscribing!',
            'data' => $newsletter,
        ]);
    }
}

