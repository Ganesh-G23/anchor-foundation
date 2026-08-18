<?php

namespace App\Http\Controllers\Website;

use Illuminate\Http\Request;

class ContactController extends BaseWebsiteController
{
    public function index()
    {
        $contact = $this->dataOrEmpty($this->api->get('contactus/get'));

        return view('website.contact', [
            'pageTitle' => 'Contact Us',
            'navActive' => 'contact',
            'footerClass' => 'inner-footer',
            'info' => $contact,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $message = !empty($validated['subject'])
            ? "Subject: {$validated['subject']}\n\n{$validated['message']}"
            : $validated['message'];

        $response = $this->api->post('contactus/save', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'message' => $message,
        ]);

        if (!empty($response['success'])) {
            return back()->with('success', $response['msg'] ?? 'Message sent successfully.');
        }

        $error = $response['error'] ?? null;
        if (!$error && !empty($response['errors']) && is_array($response['errors'])) {
            $error = implode(' ', $response['errors']);
        }

        return back()
            ->withInput()
            ->with('error', $error ?: 'Failed to send message.');
    }
}
