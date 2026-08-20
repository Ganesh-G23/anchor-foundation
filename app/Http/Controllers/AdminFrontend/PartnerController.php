<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class PartnerController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/partner', array_merge($request->query(), ['per_page' => 1000]));
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->listRows($apiResponse);

        return view('admin.cms.partner.list', array_merge($this->pageData('Partners', 'cms', 'partner'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
        ]));
    }

    public function add()
    {
        return view('admin.cms.partner.form', array_merge($this->pageData('Add Partner', 'cms', 'partner'), [
            'details' => (object) ['status' => '1'],
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/partner/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cms.partner.form', array_merge($this->pageData('Edit Partner', 'cms', 'partner'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]));
    }

    public function save(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/partner', $request->all()),
            url('admin/cms/partner/list'),
            'Partner saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/partner/' . $id),
            url('admin/cms/partner/list'),
            'Deleted successfully.'
        );
    }

    public function sequence(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/partner/sequence', ['order' => $request->input('order', [])]),
            null,
            'Partner order updated successfully.'
        );
    }
}
