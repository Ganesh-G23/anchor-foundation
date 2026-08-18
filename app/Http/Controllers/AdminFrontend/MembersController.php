<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class MembersController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/members', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $listData = $this->listRows($apiResponse);

        $data = array_merge($this->pageData('Executive Members', 'cms', 'members-list'), [
            'rows' => $listData['list'],
            'q' => $request->get('q', ''),
        ]);

        return view('admin.members.list', $data);
    }

    public function add()
    {
        $data = array_merge($this->pageData('Add Member', 'cms', 'members-add'), [
            'mode' => 'add',
            'details' => (object) [],
        ]);

        return view('admin.members.form', $data);
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/members/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = array_merge($this->pageData('Edit Member', 'cms', 'members-list'), [
            'mode' => 'edit',
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]);

        return view('admin.members.form', $data);
    }

    public function save(Request $request)
    {
        $apiResponse = $this->api->post('/members', $request->all());

        return $this->jsonFromApi($apiResponse, url('admin/cms/members/list'), 'Member saved successfully.');
    }

    public function delete($id)
    {
        $apiResponse = $this->api->delete('/members/' . $id);

        return $this->jsonFromApi($apiResponse, url('admin/cms/members/list'), 'Member deleted successfully.');
    }
}
