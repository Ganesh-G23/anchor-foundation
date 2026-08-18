<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class FounderController extends AdminFrontendController
{
    public function index()
    {
        $apiResponse = $this->api->get('/founder/get');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cms.founder.form', array_merge($this->pageData('Founder Message', 'cms', 'founder'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]));
    }

    public function save(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/founder', $request->all()),
            url('admin/cms/founder'),
            'Founder saved successfully.'
        );
    }
}
