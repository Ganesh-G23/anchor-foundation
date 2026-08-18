<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class DownloadCategoryController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/download-categories/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.download_category.list', array_merge($this->pageData('Download Category', 'downloads', 'category'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
            'filters' => [
                'search' => $request->get('search', ''),
                'status' => $request->get('status', ''),
            ],
        ]));
    }

    public function add()
    {
        return view('admin.download_category.form', array_merge($this->pageData('Download Category', 'downloads', 'category'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/master/download-category/save'),
        ]));
    }

    public function edit(Request $request)
    {
        $apiResponse = $this->api->get('/download-categories/get', ['id' => $request->get('id')]);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.download_category.form', array_merge($this->pageData('Download Category', 'downloads', 'category'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'formAction' => url('admin/master/download-category/save'),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'status' => $request->input('status', 1),
        ];

        return $this->jsonFromApi(
            $this->api->post('/download-categories/save', $payload),
            url('admin/master/download-category/list'),
            'Download category saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/download-categories/' . $id),
            url('admin/master/download-category/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'name' => '',
            'status' => '1',
        ];
    }
}
