<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdditionalDonation;
use App\Exceptions\ApiStatusZeroException;

class AdditionalDonationController extends Controller
{
    function getAdditionalDonation(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $slug = $request->get('slug');
            $additionalDonation = AdditionalDonation::where('slug', $slug)->first();
            if (!$additionalDonation) {
                throw new ApiStatusZeroException("Additional donation not found!");
            }
            $this->response['data'] = $additionalDonation;
            return response()->json($this->response);
        });
    }
}
