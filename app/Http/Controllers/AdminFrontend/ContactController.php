<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class ContactController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/contact/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->listRows($apiResponse);

        return view('admin.cms.contact_detail.list', array_merge($this->pageData('Contact Details', 'cms', 'contact'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
            'filters' => ['search' => $request->get('search', '')],
        ]));
    }

    public function add()
    {
        return view('admin.cms.contact_detail.form', array_merge($this->pageData('Add Contact Detail', 'cms', 'contact'), [
            'details' => (object) [],
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/contact/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cms.contact_detail.form', array_merge($this->pageData('Edit Contact Detail', 'cms', 'contact'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]));
    }

    public function save(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/contact/save', $request->all()),
            url('admin/cms/contact-detail/list'),
            'Contact detail saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/contact/' . $id),
            url('admin/cms/contact-detail/list'),
            'Deleted successfully.'
        );
    }
}
