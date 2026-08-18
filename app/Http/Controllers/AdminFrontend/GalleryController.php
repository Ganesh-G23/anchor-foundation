<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class GalleryController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $query = array_merge($request->query(), ['per_page' => 500]);
        $apiResponse = $this->api->get('/galleries', $query);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.gallery.list', array_merge($this->pageData('Gallery', 'gallery', 'list'), [
            'rows' => $data['list'] ?? [],
        ]));
    }

    public function add()
    {
        return view('admin.gallery.form', array_merge($this->pageData('Gallery', 'gallery', 'add'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/gallery/save'),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/galleries/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.gallery.form', array_merge($this->pageData('Gallery', 'gallery', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'formAction' => url('admin/gallery/save'),
        ]));
    }

    public function save(Request $request)
    {
        $images = [];
        foreach ($request->input('images', []) as $image) {
            if (empty($image['image'])) {
                continue;
            }

            $entry = [
                'image' => $image['image'],
                'short_description' => $image['short_description'] ?? '',
                'is_primary' => (string) ($image['is_primary'] ?? '0'),
            ];

            if (!empty($image['id'])) {
                $entry['id'] = (int) $image['id'];
            }

            $images[] = $entry;
        }

        $payload = [
            'id' => $request->input('id'),
            'title' => $request->input('title'),
            'short_description' => $request->input('short_description'),
            'status' => $request->input('status', 1),
            'images' => $images,
        ];

        return $this->jsonFromApi(
            $this->api->post('/galleries', $payload),
            url('admin/gallery/list'),
            'Gallery saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/galleries/' . $id),
            url('admin/gallery/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'title' => '',
            'short_description' => '',
            'status' => '1',
            'images' => [],
        ];
    }
}
