<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class ProgramController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/program', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.program.list', array_merge($this->pageData('Program', 'programs', 'list'), [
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
        return view('admin.program.form', array_merge($this->pageData('Add Program', 'programs', 'list'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/program/save'),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/program/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.program.form', array_merge($this->pageData('Edit Program', 'programs', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'formAction' => url('admin/program/save'),
        ]));
    }

    public function detail($id)
    {
        $apiResponse = $this->api->get('/program/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        if (!is_array($data) || empty($data['id'])) {
            return redirect('admin/program/list')->with('error', 'Program not found.');
        }

        return view('admin.program.detail', array_merge($this->pageData('Program Details', 'programs', 'list'), [
            'program' => (object) $data,
            'activeTab' => 'overview',
        ]));
    }

    public function videos(Request $request, $id)
    {
        $apiResponse = $this->api->get('/program/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $programData = $this->apiData($apiResponse, 'data', []);
        if (!is_array($programData) || empty($programData['id'])) {
            return redirect('admin/program/list')->with('error', 'Program not found.');
        }

        $videosResponse = $this->api->get('/program/' . $id . '/videos', $request->query());
        if ($redirect = $this->ensureAuthorized($videosResponse)) {
            return $redirect;
        }

        $videosData = $this->apiData($videosResponse, 'data', []);

        return view('admin.program.videos', array_merge($this->pageData('Program Videos', 'programs', 'list'), [
            'program' => (object) $programData,
            'rows' => $videosData['list'] ?? [],
            'pagination' => $videosData,
            'filters' => [
                'search' => $request->get('search', ''),
                'status' => $request->get('status', ''),
            ],
            'activeTab' => 'videos',
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'playlist_id' => $request->input('playlist_id'),
            'description' => $request->input('description'),
            'status' => $request->input('status', 1),
            'image' => $request->input('image'),
        ];

        return $this->jsonFromApi(
            $this->api->post('/program', $payload),
            url('admin/program/list'),
            'Program saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/program/' . $id),
            url('admin/program/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'name' => '',
            'playlist_id' => '',
            'description' => '',
            'status' => '1',
            'image' => '',
            'image_path' => '',
        ];
    }
}
