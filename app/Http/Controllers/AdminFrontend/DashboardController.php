<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class DashboardController extends AdminFrontendController
{
    public function index(Request $request)
    {
        $apiResponse = $this->api->get('/dashboard', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $recentResponse = $this->api->get('/donation/list', ['page' => 1, 'per_page' => 10]);
        $recentDonations = data_get($this->apiData($recentResponse, 'data', []), 'list', []);

        $data = array_merge($this->pageData('Dashboard', 'dashboard'), [
            'stats' => $this->apiData($apiResponse, 'data', []),
            'recentDonations' => $recentDonations,
        ]);

        return view('admin.dashboard', $data);
    }
}
