<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class CauseCategoryController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/master/cause-categories', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.cause_category.list', array_merge($this->pageData('Cause Category', 'causes', 'category'), [
            'rows' => $data['list'] ?? [],
        ]));
    }

    public function view($id)
    {
        $apiResponse = $this->api->get('/master/cause-categories/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cause_category.view', array_merge($this->pageData('Cause Category Details', 'causes', 'category'), [
            'details' => $this->apiData($apiResponse, 'data', []),
        ]));
    }

    public function add()
    {
        return view('admin.cause_category.form', array_merge($this->pageData('Cause Category', 'causes', 'category'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/master/cause-category/save'),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/master/cause-categories/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.cause_category.form', array_merge($this->pageData('Cause Category', 'causes', 'category'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'formAction' => url('admin/master/cause-category/save'),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'icon' => $request->input('icon'),
            'show_on_home' => $request->input('show_on_home', 0),
            'description' => $request->input('description'),
            'seo_title' => $request->input('seo_title'),
            'seo_keywords' => $request->input('seo_keywords'),
            'seo_description' => $request->input('seo_description'),
            'status' => $request->input('status', 1),
        ];

        return $this->jsonFromApi(
            $this->api->post('/master/cause-categories', $payload),
            url('admin/master/cause-category/list'),
            'Record saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/master/cause-categories/' . $id),
            url('admin/master/cause-category/list'),
            'Record deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'name' => '',
            'icon' => '',
            'icon_path' => '',
            'show_on_home' => '0',
            'description' => '',
            'seo_title' => '',
            'seo_keywords' => '',
            'seo_description' => '',
            'status' => '1',
        ];
    }
}
