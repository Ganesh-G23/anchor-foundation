<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class EventController extends AdminFrontendController
{
    protected string $apiPath = '/events';

    public function list(Request $request)
    {
        $apiResponse = $this->api->get($this->apiPath, $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.event.list', array_merge($this->pageData('Events', 'events', 'list'), [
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
        return view('admin.event.form', array_merge($this->pageData('Events', 'events', 'list'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/events/save'),
            'categories' => $this->fetchEventCategories(),
            'tags' => $this->fetchEventTags(),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get($this->apiPath . '/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        $details = array_merge($this->defaultFormValues(), is_array($data) ? $data : []);

        if (!empty($data['categories']) && is_array($data['categories'])) {
            $details['category_ids'] = collect($data['categories'])->pluck('id')->map(fn ($v) => (int) $v)->all();
        }

        if (!empty($data['tags']) && is_array($data['tags'])) {
            $details['tag_ids'] = collect($data['tags'])->pluck('id')->map(fn ($v) => (int) $v)->all();
        }

        foreach (['from_date', 'to_date'] as $dateField) {
            if (!empty($details[$dateField]) && strlen($details[$dateField]) > 10) {
                $details[$dateField] = substr($details[$dateField], 0, 10);
            }
        }

        return view('admin.event.form', array_merge($this->pageData('Events', 'events', 'list'), [
            'details' => (object) $details,
            'formAction' => url('admin/events/save'),
            'categories' => $this->fetchEventCategories(),
            'tags' => $this->fetchEventTags(),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'title' => $request->input('title'),
            'status' => $request->input('status', 1),
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
            'location' => $request->input('location'),
            'short_desc' => $request->input('short_desc'),
            'description' => $request->input('description'),
            'thumbnail_image' => $request->input('thumbnail_image'),
            'category_ids' => $request->input('category_ids', []),
            'tag_ids' => $request->input('tag_ids', []),
            'seo_title' => $request->input('seo_title'),
            'seo_description' => $request->input('seo_description'),
            'seo_keywords' => $request->input('seo_keywords'),
        ];

        return $this->jsonFromApi(
            $this->api->post($this->apiPath, $payload),
            url('admin/events/list'),
            'Event saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete($this->apiPath . '/' . $id),
            url('admin/events/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'title' => '',
            'status' => '1',
            'from_date' => '',
            'to_date' => '',
            'location' => '',
            'short_desc' => '',
            'description' => '',
            'thumbnail_image' => '',
            'thumbnail_image_path' => '',
            'category_ids' => [],
            'tag_ids' => [],
            'seo_title' => '',
            'seo_description' => '',
            'seo_keywords' => '',
        ];
    }

    protected function fetchEventCategories(): array
    {
        $apiResponse = $this->api->get('/common/event-category-list', ['search' => '']);
        $list = $this->apiData($apiResponse, 'data.list', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }

    protected function fetchEventTags(): array
    {
        $apiResponse = $this->api->get('/common/event-tag-list', ['search' => '']);
        $list = $this->apiData($apiResponse, 'data.list', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }
}
