<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use App\Models\ManageFooter;
use Illuminate\Http\Request;

class ManageFooterController extends Controller
{
    public function index()
    {
        $contact = ManageFooter::first();

        if (!$contact) {
            return response()->json(['message' => 'data not found'], 404);
        }

        return response()->json($contact);
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:255',
            'mobile' => 'required|string',
            'address' => 'required|string',
            'copy_rights' => 'required|string',
            'facebook' => 'required|string',
            'youtube' => 'required|string',
            'linkedin' => 'required|string',
            'twitter' => 'required|string',
            'instagram' => 'required|string'
        ]);

        $contact = ManageFooter::first();

        if (!$contact) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $contact->update([
            'email' => $request->email,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'copy_rights' => $request->copy_rights,
            'facebook' => $request->facebook,
            'youtube' => $request->youtube,
            'instagram' => $request->instagram,
            'twitter' => $request->twitter,
            'linkedin' => $request->linkedin,
        ]);

        return response()->json(['message' => 'Footer updated successfully']);
    }
}
