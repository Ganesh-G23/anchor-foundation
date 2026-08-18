<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class InitiativeController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/ourinitiatives/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.initiative.list', array_merge($this->pageData('Initiatives', 'initiatives', 'list'), [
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
        return view('admin.initiative.form', array_merge($this->pageData('Add Initiative', 'initiatives', 'list'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/initiatives/save'),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/ourinitiatives/get', ['id' => $id]);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        $details = is_array($data) ? $data : [];

        return view('admin.initiative.form', array_merge($this->pageData('Edit Initiative', 'initiatives', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), $details),
            'formAction' => url('admin/initiatives/save'),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'title' => $request->input('title'),
            'image' => $request->input('image'),
            'short_description' => $request->input('short_description'),
            'long_description' => $request->input('long_description'),
            'initiative_status' => (int) $request->input('initiative_status', 1),
            'seo_title' => $request->input('seo_title'),
            'seo_description' => $request->input('seo_description'),
            'seo_keywords' => $request->input('seo_keywords'),
            'status' => $request->input('status', 1),
            'images' => array_values(array_filter($request->input('images', []))),
        ];

        return $this->jsonFromApi(
            $this->api->post('/ourinitiatives/save', $payload),
            url('admin/initiatives/list'),
            'Initiative saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi($this->api->delete('/ourinitiatives/' . $id), url('admin/initiatives/list'), 'Deleted successfully.');
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'title' => '',
            'image' => '',
            'image_path' => '',
            'images' => [],
            'images_path' => [],
            'short_description' => '',
            'long_description' => '',
            'initiative_status' => '1',
            'seo_title' => '',
            'seo_description' => '',
            'seo_keywords' => '',
            'status' => '1',
        ];
    }
}
