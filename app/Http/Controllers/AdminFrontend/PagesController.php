<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class PagesController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/pages/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->listRows($apiResponse);

        return view('admin.cms.pages.list', array_merge($this->pageData('Pages', 'cms', 'pages'), [
            'rows' => $data['list'] ?? [],
        ]));
    }

    public function edit(Request $request)
    {
        $apiResponse = $this->api->get('/pages/get', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cms.pages.form', array_merge($this->pageData('Edit Page', 'cms', 'pages'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]));
    }

    public function save(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/pages/save', $request->all()),
            url('admin/cms/pages/list'),
            'Page saved successfully.'
        );
    }
}
