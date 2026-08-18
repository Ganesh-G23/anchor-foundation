<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\Donation;
use App\Exceptions\ApiStatusZeroException;

class DonorController extends Controller
{
    function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;

            $query = Donor::withCount('donations')->withSum('donations', 'donation_amount')->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('donor_name', 'like', '%' . $search . '%');
                    $query->orWhere('donor_email', 'like', '%' . $search . '%');
                    $query->orWhere('donor_contact', 'like', '%' . $search . '%');
                    $query->orWhere('address1', 'like', '%' . $search . '%');
                    $query->orWhere('address2', 'like', '%' . $search . '%');
                    $query->orWhere('city', 'like', '%' . $search . '%');
                    $query->orWhere('state', 'like', '%' . $search . '%');
                    $query->orWhere('pincode', 'like', '%' . $search . '%');
                    $query->orWhere('country', 'like', '%' . $search . '%');
                });
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $donors = $query->offset($offset)->limit($perPage)->get();
          
            $total_donation_count = $donors->sum('donations_count');
            $total_donation_amount = $donors->sum('donations_sum_donation_amount');

            $stack = [
                'total_donation_count' => $total_donation_count,
                'total_donation_amount' => $total_donation_amount,
            ];
            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'stack' => $stack,
                'search' => $search,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $donors,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $donor = Donor::with('donations')->find($id);
            if (!$donor) {
                throw new ApiStatusZeroException('donor not found');
            }

            $this->response['data'] = $donor;
            return response()->json($this->response);
        });
    }

    function donorOverview(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $donor = Donor::find($id);
            if (!$donor) {
                throw new ApiStatusZeroException('donor not found');
            }

            $totalDonationCount = Donation::where('donor_id', $id)->count();
            $totalDonationAmount = Donation::where('donor_id', $id)->sum('donation_amount');
            $totalCauseDonationCount = Donation::where('donor_id', $id)->where('donation_type_id', 1)->count();
            $totalInitiativeDonationCount = Donation::where('donor_id', $id)->where('donation_type_id', 2)->count();
            $totalCauseDonationAmount = Donation::where('donor_id', $id)->where('donation_type_id', 1)->sum('donation_amount');
            $totalInitiativeDonationAmount = Donation::where('donor_id', $id)->where('donation_type_id', 2)->sum('donation_amount');
            $totalEventDonationCount = Donation::where('donor_id', $id)->where('donation_type_id', 4)->count();
            $totalEventDonationAmount = Donation::where('donor_id', $id)->where('donation_type_id', 4)->sum('donation_amount');
            $totalAdditionalDonationCount = Donation::where('donor_id', $id)->where('donation_type_id', 5)->count();
            $totalAdditionalDonationAmount = Donation::where('donor_id', $id)->where('donation_type_id', 5)->sum('donation_amount');

            $data = [
                'total_donation_count' => $totalDonationCount,
                'total_cause_donation_count' => $totalCauseDonationCount,
                'total_initiative_donation_count' => $totalInitiativeDonationCount,
                'total_event_donation_count' => $totalEventDonationCount,
                'total_additional_donation_count' => $totalAdditionalDonationCount,
                'total_donation_amount' => $totalDonationAmount,
                'total_cause_donation_amount' => $totalCauseDonationAmount,
                'total_initiative_donation_amount' => $totalInitiativeDonationAmount,
                'total_event_donation_amount' => $totalEventDonationAmount,
                'total_additional_donation_amount' => $totalAdditionalDonationAmount,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    
}
