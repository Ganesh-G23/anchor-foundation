<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class CauseApplicationController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/cause-application', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.cause_application.list', array_merge($this->pageData('Cause Application', 'causes', 'list'), [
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
        return view('admin.cause_application.form', array_merge($this->pageData('Add Cause Application', 'causes', 'list'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/cause-application/save'),
            'causeCategories' => $this->fetchCauseCategories(),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/cause-application/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        $details = is_array($data) ? $data : [];

        return view('admin.cause_application.form', array_merge($this->pageData('Edit Cause Application', 'causes', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), $details, [
                'category_ids' => $this->extractCategoryIds($details),
            ]),
            'formAction' => url('admin/cause-application/save'),
            'causeCategories' => $this->fetchCauseCategories(),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'short_description' => $request->input('short_description'),
            'amount' => $request->input('amount'),
            'category_ids' => array_values(array_filter($request->input('category_ids', []))),
            'photos' => array_values(array_filter($request->input('photos', []))),
            'status' => $request->input('status', 1),
            'show_on_home' => $request->input('show_on_home') ? 1 : 0,
            'primary_image' => $request->input('primary_image'),
            'video' => $request->input('video'),
        ];

        return $this->jsonFromApi(
            $this->api->post('/cause-application/save', $payload),
            url('admin/cause-application/list'),
            'Cause application saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi($this->api->delete('/cause-application/' . $id), url('admin/cause-application/list'), 'Deleted successfully.');
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'name' => '',
            'description' => '',
            'short_description' => '',
            'amount' => '',
            'category_ids' => [],
            'photos' => [],
            'photos_path' => [],
            'status' => '1',
            'show_on_home' => 0,
            'primary_image' => '',
            'primary_image_path' => '',
            'video' => '',
            'video_path' => '',
        ];
    }

    protected function fetchCauseCategories(): array
    {
        $apiResponse = $this->api->get('/master/cause-categories');
        $list = $this->apiData($apiResponse, 'data.list', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }

    protected function extractCategoryIds(array $details): array
    {
        $categories = $details['cause_application_categories'] ?? [];

        return collect(is_array($categories) ? $categories : [])
            ->map(function ($row) {
                if (is_array($row)) {
                    return data_get($row, 'cause_category.id', data_get($row, 'cause_category_id'));
                }

                return data_get($row, 'cause_category.id', data_get($row, 'cause_category_id'));
            })
            ->filter()
            ->values()
            ->all();
    }
}
