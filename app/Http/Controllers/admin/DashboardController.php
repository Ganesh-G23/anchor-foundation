<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cause;
use App\Models\Blog;
use App\Models\News;
use App\Models\Event;
use App\Models\UserProfile;
use App\Models\Newsletter;

class DashboardController extends Controller
{
    //
public function getDashboardData()
    {
        try {
            $data = [
                'total_donations' => Cause::sum('raised_amount'),
                'total_customer' => UserProfile::count(),
                'total_causes' => Cause::count(),
                'total_blogs' => Blog::count(),
                'total_news' => News::count(),
                'total_subscriptions' =>Newsletter::count(),
                'total_events'=>Event::count(),
                'total_completed_causes' => Cause::where('status', 'completed')->count(),
                'total_pending_causes' => Cause::where('status', 'pending')->count(),
                'total_rejected_causes' => Cause::where('status', 'rejected')->count(),
                'total_approved_causes' => Cause::where('status', 'approved')->count()
                // 'latest_donors' => Donation::latest()->take(5)->get(['name', 'amount', 'created_at']),
                // 'top_donors' => Donation::select('name')
                //     ->groupBy('name')
                //     ->orderByRaw('SUM(amount) DESC')
                //     ->take(5)
                //     ->get(),
            ];

            return response()->json(['status' => true, 'data' => $data], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Something went wrong.'], 500);
        }
    }
}
