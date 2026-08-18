<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class BlogCategoryController extends AdminFrontendController
{
    protected string $apiPath = '/blog-categories';

    public function list(Request $request)
    {
        $apiResponse = $this->api->get($this->apiPath, $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.blog_category.list', array_merge($this->pageData('Blog Category', 'blogs', 'category'), [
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
        return view('admin.blog_category.form', array_merge($this->pageData('Blog Category', 'blogs', 'category'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/blog-category/save'),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get($this->apiPath . '/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.blog_category.form', array_merge($this->pageData('Blog Category', 'blogs', 'category'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'formAction' => url('admin/blog-category/save'),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'image' => $request->input('image'),
            'description' => $request->input('description'),
            'seo_title' => $request->input('seo_title'),
            'seo_description' => $request->input('seo_description'),
            'seo_keywords' => $request->input('seo_keywords'),
            'status' => $request->input('status', 1),
        ];

        return $this->jsonFromApi(
            $this->api->post($this->apiPath, $payload),
            url('admin/blog-category/list'),
            'Category saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete($this->apiPath . '/' . $id),
            url('admin/blog-category/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'name' => '',
            'description' => '',
            'image' => '',
            'image_path' => '',
            'seo_title' => '',
            'seo_description' => '',
            'seo_keywords' => '',
            'status' => '1',
        ];
    }
}
