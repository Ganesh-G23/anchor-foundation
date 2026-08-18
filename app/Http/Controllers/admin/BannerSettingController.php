<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BannerSetting;
use App\Models\Cause;
use Illuminate\Http\Request;

class BannerSettingController extends Controller
{
   public function getBannerCause()
{
    $bannerCauses = BannerSetting::with('cause')->get();
    return response()->json(['banner_cause' => $bannerCauses]);
}

public function updateBannerCause(Request $request)
{
    $request->validate([
        'cause_ids' => 'required|array|max:5',
        'cause_ids.*' => 'exists:causes,id',
    ]);

    // Delete existing selections
    BannerSetting::truncate();

    // Insert new selections
    foreach ($request->cause_ids as $causeId) {
        BannerSetting::create(['cause_id' => $causeId]);
    }

    return response()->json(['message' => 'Banner causes updated successfully']);
}
}
