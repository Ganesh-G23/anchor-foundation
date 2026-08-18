<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactDetails;

class ContactDetailsController extends Controller
{
    public function index()
    {
        $contact = ContactDetails::first();

        if (!$contact) {
            return response()->json(['message' => 'contact not found'], 404);
        }

        return response()->json($contact);
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:255',
            'mobile' => 'required|string',
            'address' => 'required|string'
        ]);

        $contact = ContactDetails::first();

        if (!$contact) {
            return response()->json(['message' => 'Privacy policy not found'], 404);
        }

        $contact->update([
            'email' => $request->email,
            'mobile' => $request->mobile,
            'address' => $request->address,
        ]);

        return response()->json(['message' => 'contact updated successfully']);
    }
}
