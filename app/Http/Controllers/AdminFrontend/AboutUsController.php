<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class AboutUsController extends AdminFrontendController
{
    public function index()
    {
        $apiResponse = $this->api->get('/aboutus/get');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cms.aboutus.form', array_merge($this->pageData('About Us', 'cms', 'aboutus'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]));
    }

    public function save(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/aboutus', $request->all()),
            url('admin/cms/aboutus'),
            'About Us saved successfully.'
        );
    }
}
