<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class DownloadController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/download/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.downloads.list', array_merge($this->pageData('Downloads', 'downloads', 'list'), [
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
        return view('admin.downloads.form', array_merge($this->pageData('Downloads', 'downloads', 'add'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/downloads/save'),
            'categories' => $this->fetchDownloadCategories(),
        ]));
    }

    public function edit(Request $request)
    {
        $apiResponse = $this->api->get('/download/get', ['id' => $request->get('id')]);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.downloads.form', array_merge($this->pageData('Downloads', 'downloads', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'formAction' => url('admin/downloads/save'),
            'categories' => $this->fetchDownloadCategories(),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'title' => $request->input('title'),
            'download_category_id' => $request->input('download_category_id'),
            'status' => $request->input('status', 1),
            'image' => $request->input('image'),
            'file' => $request->input('file'),
        ];

        return $this->jsonFromApi(
            $this->api->post('/download/save', $payload),
            url('admin/downloads/list'),
            'Download saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/download/' . $id),
            url('admin/downloads/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'title' => '',
            'download_category_id' => '',
            'status' => '1',
            'image' => '',
            'image_path' => '',
            'file' => '',
            'file_path' => '',
        ];
    }

    protected function fetchDownloadCategories(): array
    {
        $apiResponse = $this->api->get('/download-categories/list', ['per_page' => 500, 'status' => 1]);
        $list = $this->apiData($apiResponse, 'data.list', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }
}
