<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class ProjectController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/projects', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.project.list', array_merge($this->pageData('Projects', 'projects', 'list'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
            'filters' => [
                'search' => $request->get('search', ''),
                'status' => $request->get('status', ''),
                'initiative_id' => $request->get('initiative_id', ''),
            ],
        ]));
    }

    public function add(Request $request)
    {
        return view('admin.project.form', array_merge($this->pageData('Add Project', 'projects', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), [
                'initiative_id' => $request->get('initiative_id', ''),
            ]),
            'formAction' => url('admin/projects/save'),
            'projectCategories' => $this->fetchProjectCategories(),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/projects/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        $details = is_array($data) ? $data : [];

        if (!empty($details['start_date'])) {
            $details['start_date'] = substr((string) $details['start_date'], 0, 10);
        }

        return view('admin.project.form', array_merge($this->pageData('Edit Project', 'projects', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), $details),
            'formAction' => url('admin/projects/save'),
            'projectCategories' => $this->fetchProjectCategories(),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'initiative_id' => $request->input('initiative_id'),
            'title' => $request->input('title'),
            'sub_title' => $request->input('sub_title'),
            'description' => $request->input('description'),
            'budget' => $request->input('budget'),
            'location' => $request->input('location'),
            'start_date' => $request->input('start_date'),
            'status' => $request->input('status', 1),
            'project_category_id' => $request->input('project_category_id'),
            'thambnail_image' => $request->input('thambnail_image'),
            'thumbnail_images' => array_values(array_filter($request->input('thumbnail_images', []))),
            'before_project_images' => array_values(array_filter($request->input('before_project_images', []))),
            'after_project_images' => array_values(array_filter($request->input('after_project_images', []))),
        ];

        return $this->jsonFromApi(
            $this->api->post('/projects', $payload),
            url('admin/projects/list'),
            'Project saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi($this->api->delete('/projects/' . $id), url('admin/projects/list'), 'Deleted successfully.');
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'initiative_id' => '',
            'title' => '',
            'sub_title' => '',
            'description' => '',
            'budget' => '',
            'location' => '',
            'start_date' => '',
            'status' => '1',
            'project_category_id' => '',
            'thambnail_image' => '',
            'thambnail_image_path' => '',
            'thumbnail_images' => [],
            'thumbnail_images_path' => [],
            'before_project_images' => [],
            'before_project_images_path' => [],
            'after_project_images' => [],
            'after_project_images_path' => [],
        ];
    }

    protected function fetchProjectCategories(): array
    {
        $apiResponse = $this->api->get('/common/project-category-list');
        $list = $this->apiData($apiResponse, 'data.list', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }
}
