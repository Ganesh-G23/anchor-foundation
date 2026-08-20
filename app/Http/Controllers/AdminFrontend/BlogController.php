<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class BlogController extends AdminFrontendController
{
    protected string $apiPath = '/blog';

    public function list(Request $request)
    {
        $apiResponse = $this->api->get($this->apiPath, $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.blog.list', array_merge($this->pageData('Blogs', 'blogs', 'list'), [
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
        return view('admin.blog.form', array_merge($this->pageData('Blogs', 'blogs', 'list'), [
            'details' => (object) $this->defaultFormValues(),
            'formAction' => url('admin/blog/save'),
            'categories' => $this->fetchBlogCategories(),
            'tags' => $this->fetchBlogTags(),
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

        return view('admin.blog.form', array_merge($this->pageData('Blogs', 'blogs', 'list'), [
            'details' => (object) $details,
            'formAction' => url('admin/blog/save'),
            'categories' => $this->fetchBlogCategories($data['categories'] ?? []),
            'tags' => $this->fetchBlogTags(),
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'title' => $request->input('title'),
            'image' => $request->input('image'),
            'thumbnail_image' => $request->input('thumbnail_image'),
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'publish_date' => $request->input('publish_date'),
            'category_ids' => $request->input('category_ids', []),
            'tag_ids' => $request->input('tag_ids', []),
            'seo_title' => $request->input('seo_title'),
            'seo_description' => $request->input('seo_description'),
            'seo_keywords' => $request->input('seo_keywords'),
            'status' => $request->input('status', 1),
        ];

        return $this->jsonFromApi(
            $this->api->post($this->apiPath, $payload),
            url('admin/blog/list'),
            'Blog saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete($this->apiPath . '/' . $id),
            url('admin/blog/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'title' => '',
            'image' => '',
            'image_path' => '',
            'thumbnail_image' => '',
            'thumbnail_image_path' => '',
            'short_description' => '',
            'description' => '',
            'category_ids' => [],
            'tag_ids' => [],
            'publish_date' => '',
            'seo_title' => '',
            'seo_description' => '',
            'seo_keywords' => '',
            'status' => '1',
        ];
    }

    protected function fetchBlogCategories(array $existingCategories = []): array
    {
        $apiResponse = $this->api->get('/common/blog-categorylist');
        $list = $this->apiData($apiResponse, 'data.list', []);

        $categories = collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->keyBy(fn ($item) => (int) ($item['id'] ?? 0));

        foreach ($existingCategories as $category) {
            $category = is_array($category) ? $category : (array) $category;
            $id = (int) ($category['id'] ?? 0);
            if ($id > 0 && !$categories->has($id)) {
                $categories->put($id, $category);
            }
        }

        return $categories->values()->all();
    }

    protected function fetchBlogTags(): array
    {
        $apiResponse = $this->api->get('/common/blog-taglist');
        $list = $this->apiData($apiResponse, 'data.list', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }
}
