<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\CauseApplication;
use App\Models\CauseCategory;
use App\Models\OurInitiative;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeSettingController extends Controller
{
    function updateSettings(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'home_slider_initiatives_ids' => 'nullable|array|exists:our_initiatives,id',
                'navbar_button_enabled' => 'nullable',
                'navbar_button_text' => 'nullable',
                'navbar_cause_enabled' => 'nullable',
                'navbar_impact_enabled' => 'nullable',
                'navbar_button_url' => 'nullable',
                'navbar_strip_enabled' => 'nullable|in:0,1',
                'navbar_strip_text' => 'nullable',
                'navbar_strip_url' => 'nullable',
                'first_paragraph_title' => 'nullable|string',
                'first_paragraph_subtitle' => 'nullable|string',
                'second_paragraph_title' => 'nullable|string',
                'second_paragraph_subtitle' => 'nullable|string',
            ]);

            $urgentCausesIds = $request->urgent_causes_ids ?? [];
            $homeSliderCausesIds = $request->home_slider_causes_ids ?? []; // limit: 5
            $homeSliderInitiativesIds = $request->home_slider_initiatives_ids ?? []; // limit: 2
            $homeSliderCategoriesIds = $request->home_slider_categories_ids ?? []; // limit: 5
            $navbarButtonEnabled = $request->navbar_button_enabled ?? 0;
            $navbarCauseEnabled = $request->navbar_cause_enabled ?? 0;
            $navbarImpactEnabled = $request->navbar_impact_enabled ?? 0;
            $navbarButtonText = $request->navbar_button_text ?? '';
            $navbarButtonUrl = $request->navbar_button_url ?? '';
            $navbarStripEnabled = $request->navbar_strip_enabled ?? 0;
            $navbarStripText = $request->navbar_strip_text ?? '';
            $navbarStripUrl = $request->navbar_strip_url ?? '';
            $firstParagraphTitle = $request->first_paragraph_title ?? '';
            $firstParagraphSubtitle = $request->first_paragraph_subtitle ?? '';
            $secondParagraphTitle = $request->second_paragraph_title ?? '';
            $secondParagraphSubtitle = $request->second_paragraph_subtitle ?? '';

            DB::beginTransaction();

            OurInitiative::where('home_slider_initiative', 1)->update(['home_slider_initiative' => 0]);
            $homeSliderInitiatives = OurInitiative::where('home_slider_initiative', 1)->count();
            if ($homeSliderInitiatives >= 2) {
                DB::rollBack();
                throw new ApiStatusZeroException('Home bottom slider initiatives limit reached. Only 2 initiatives can be shown on home bottom slider.');
            }

            OurInitiative::whereIn('id', $homeSliderInitiativesIds)->update(['home_slider_initiative' => 1]);

            $websiteSetting = WebsiteSetting::first();
            if (!$websiteSetting) $websiteSetting = new WebsiteSetting();
            $websiteSetting->navbar_button_enabled = $navbarButtonEnabled;
            $websiteSetting->navbar_button_text = $navbarButtonText;
            $websiteSetting->navbar_button_url = $navbarButtonUrl;
            $websiteSetting->navbar_cause_enabled = $navbarCauseEnabled;
            $websiteSetting->navbar_impact_enabled = $navbarImpactEnabled;
            $websiteSetting->navbar_strip_enabled = $navbarStripEnabled;
            $websiteSetting->navbar_strip_text = $navbarStripText;
            $websiteSetting->navbar_strip_url = $navbarStripUrl;
            $websiteSetting->first_paragraph_title = $firstParagraphTitle;
            $websiteSetting->first_paragraph_subtitle = $firstParagraphSubtitle;
            $websiteSetting->second_paragraph_title = $secondParagraphTitle;
            $websiteSetting->second_paragraph_subtitle = $secondParagraphSubtitle;
            $websiteSetting->save();

            DB::commit();

            $this->response['msg'] = 'Home settings updated successfully';
            return response()->json($this->response);
        });
    }

    function getSettings(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $websiteSetting = WebsiteSetting::first();

            $homeSliderInitiatives = OurInitiative::select('id', 'title', 'image')->where('home_slider_initiative', 1)->get();

            $data = [
                'home_slider_initiatives' => $homeSliderInitiatives ?? [],
                'navbar_button_enabled' => $websiteSetting->navbar_button_enabled ?? 0,
                'navbar_button_text' => $websiteSetting->navbar_button_text ?? '',
                'navbar_button_url' => $websiteSetting->navbar_button_url ?? '',
                'navbar_strip_enabled' => $websiteSetting->navbar_strip_enabled ?? 0,
                'navbar_strip_text' => $websiteSetting->navbar_strip_text ?? '',
                'navbar_strip_url' => $websiteSetting->navbar_strip_url ?? '',
                'first_paragraph_title' => $websiteSetting->first_paragraph_title ?? '',
                'first_paragraph_subtitle' => $websiteSetting->first_paragraph_subtitle ?? '',
                'second_paragraph_title' => $websiteSetting->second_paragraph_title ?? '',
                'second_paragraph_subtitle' => $websiteSetting->second_paragraph_subtitle ?? '',
                'navbar_cause_enabled' => $websiteSetting->navbar_cause_enabled ?? 0,
                'navbar_impact_enabled' => $websiteSetting->navbar_impact_enabled ?? 0,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }
}
