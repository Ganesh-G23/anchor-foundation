<?php

namespace App\Http\Controllers\AdminFrontend;

use App\Models\OurInitiative;
use Illuminate\Http\Request;

class HomeSettingsController extends AdminFrontendController
{
    public function index()
    {
        $apiResponse = $this->api->get('/home-settings');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $details = (object) ($this->apiData($apiResponse, 'data', []) ?? []);
        $initiatives = OurInitiative::query()
            ->select('id', 'title')
            ->where('status', 1)
            ->orderBy('title')
            ->get();

        return view('admin.cms.home_page_settings.form', array_merge($this->pageData('Home Page Settings', 'cms', 'home-settings'), [
            'details' => $details,
            'initiatives' => $initiatives,
        ]));
    }

    public function save(Request $request)
    {
        $current = $this->apiData($this->api->get('/home-settings'), 'data', []);

        $payload = [
            'home_slider_initiatives_ids' => $request->input('home_slider_initiatives_ids', []),
            'navbar_button_enabled' => $current['navbar_button_enabled'] ?? 0,
            'navbar_button_text' => $current['navbar_button_text'] ?? '',
            'navbar_button_url' => $current['navbar_button_url'] ?? '',
            'navbar_cause_enabled' => $request->boolean('navbar_cause_enabled') ? 1 : 0,
            'navbar_impact_enabled' => $request->boolean('navbar_impact_enabled') ? 1 : 0,
            'navbar_strip_enabled' => $current['navbar_strip_enabled'] ?? 0,
            'navbar_strip_text' => $current['navbar_strip_text'] ?? '',
            'navbar_strip_url' => $current['navbar_strip_url'] ?? '',
            'first_paragraph_title' => $current['first_paragraph_title'] ?? '',
            'first_paragraph_subtitle' => $current['first_paragraph_subtitle'] ?? '',
            'second_paragraph_title' => $current['second_paragraph_title'] ?? '',
            'second_paragraph_subtitle' => $current['second_paragraph_subtitle'] ?? '',
        ];

        return $this->jsonFromApi(
            $this->api->post('/home-settings', $payload),
            url('admin/cms/home-page-settings'),
            'Home settings saved successfully.'
        );
    }
}
