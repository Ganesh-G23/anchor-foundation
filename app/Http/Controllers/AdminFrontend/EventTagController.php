<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class EventTagController extends AdminFrontendController
{
    protected string $apiPath = '/event-tags';

    public function list(Request $request)
    {
        $apiResponse = $this->api->get($this->apiPath, $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.event_tag.list', array_merge($this->pageData('Event Tag', 'events', 'tag'), [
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
        return redirect('admin/event-tag/list');
    }

    public function edit($id)
    {
        return redirect('admin/event-tag/list');
    }

    public function get($id)
    {
        $apiResponse = $this->api->get($this->apiPath . '/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'seo_title' => $request->input('seo_title'),
            'seo_description' => $request->input('seo_description'),
            'seo_keywords' => $request->input('seo_keywords'),
            'status' => $request->input('status', 1),
        ];

        return $this->jsonFromApi(
            $this->api->post($this->apiPath, $payload),
            null,
            'Tag saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete($this->apiPath . '/' . $id),
            url('admin/event-tag/list'),
            'Deleted successfully.'
        );
    }
}
