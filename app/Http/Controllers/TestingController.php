<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CauseApplication;
use App\Models\DonationUtilization;
use Carbon\Carbon;


class TestingController extends Controller
{
    public function completedCausePdf()
    {
        $cause = CauseApplication::with('entityRegistration', 'donations', 'causeCategory', 'causeApplicationCategories.causeCategory')->find(29);
        
        // Get utilizations for cause (donation_type_id = 1 for causes)
        $utilizations = DonationUtilization::with('paymentType')
            ->where('donation_type_id', 1)
            ->where('donation_id', 29)
            ->orderBy('utilization_date', 'asc')
            ->get();
        
        // Calculate totals
        $totalRaised = $cause->settled_amount ?? 0;
        $totalUtilized = $cause->utilized_amount ?? 0;
        $totalDonors = $cause->donations()->count();
        
        return view('reports.completed-cause', [
            'cause' => $cause,
            'utilizations' => $utilizations,
            'totalRaised' => $totalRaised,
            'totalUtilized' => $totalUtilized,
            'totalDonors' => $totalDonors,
            'completionDate' => Carbon::now()->format('d M Y'),
        ]);
    }

    // public function completedProjectPdf()
    // {
    //     $project = Project::with('entityRegistration', 'donations')->find(29);
        
    //     // Get utilizations for cause (donation_type_id = 1 for causes)
    //     $utilizations = DonationUtilization::with('paymentType')
    //         ->where('donation_type_id', 1)
    //         ->where('donation_id', 29)
    //         ->orderBy('utilization_date', 'asc')
    //         ->get();
        
    //     // Calculate totals
    //     $totalRaised = $cause->settled_amount ?? 0;
    //     $totalUtilized = $cause->utilized_amount ?? 0;
    //     $totalDonors = $cause->donations()->count();
        
    //     return view('reports.completed-cause', [
    //         'cause' => $cause,
    //         'utilizations' => $utilizations,
    //         'totalRaised' => $totalRaised,
    //         'totalUtilized' => $totalUtilized,
    //         'totalDonors' => $totalDonors,
    //         'completionDate' => Carbon::now()->format('d M Y'),
    //     ]);
    // }
}
