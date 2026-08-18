<?php

namespace App\Http\Controllers\Website;

use Illuminate\Http\Request;

class DonationController extends BaseWebsiteController
{
    public function index()
    {
        $data = $this->dataOrEmpty($this->api->get('additional-donation', [
            'slug' => 'direct-donation',
        ]));

        $additionalInfo = $data['additional_information'] ?? [];
        if (is_string($additionalInfo)) {
            $decoded = json_decode($additionalInfo, true);
            $additionalInfo = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($additionalInfo)) {
            $additionalInfo = [];
        }

        return view('website.donation', [
            'pageTitle' => $data['title'] ?? $data['name'] ?? 'Donation',
            'navActive' => 'donation',
            'footerClass' => 'inner-footer',
            'donation' => $data,
            'additionalInfo' => $additionalInfo,
        ]);
    }

    public function initiate(Request $request)
    {
        $payload = $request->validate([
            'donation_type_id' => 'required',
            'donation_id' => 'required',
            'donor_name' => 'nullable|string|max:255',
            'donor_email' => 'nullable|email|max:255',
            'donor_contact' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'is_anonymous' => 'required',
            'payment_method' => 'required|in:all,upi',
        ]);

        return response()->json($this->api->post('donations/initiate', $payload));
    }

    public function verifyRazorpay(Request $request)
    {
        return response()->json($this->api->post('donations/verify-razorpay-order', $request->all()));
    }

    public function verifyCashfree(Request $request)
    {
        return response()->json($this->api->post('donations/verify-cashfree-order', $request->all()));
    }
}
