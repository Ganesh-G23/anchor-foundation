<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class ImpactController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/impact/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.impact.list', array_merge($this->pageData('Impact', 'impact', 'list'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
            'filters' => [
                'search' => $request->get('search', ''),
            ],
        ]));
    }

    public function add(Request $request)
    {
        $defaults = $this->defaultFormValues();

        if ($request->filled('donation_type_id')) {
            $defaults['donation_type_id'] = $request->input('donation_type_id');
        }
        if ($request->filled('donation_id')) {
            $defaults['donation_id'] = $request->input('donation_id');
        }

        return view('admin.impact.form', array_merge($this->pageData('Add Impact', 'impact', 'list'), [
            'details' => (object) $defaults,
            'formAction' => url('admin/impact/save'),
        ]));
    }

    public function edit(Request $request)
    {
        $apiResponse = $this->api->get('/impact/get', ['id' => $request->get('id')]);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        $details = is_array($data) ? $data : [];

        if (!empty($details['publish_date'])) {
            $details['publish_date'] = substr((string) $details['publish_date'], 0, 10);
        }

        return view('admin.impact.form', array_merge($this->pageData('Edit Impact', 'impact', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), $details),
            'formAction' => url('admin/impact/save'),
        ]));
    }

    public function detail(Request $request)
    {
        $apiResponse = $this->api->get('/impact/get', ['id' => $request->get('id')]);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        if (!is_array($data) || empty($data['id'])) {
            return redirect('admin/impact/list')->with('error', 'Impact not found.');
        }

        return view('admin.impact.detail', array_merge($this->pageData('Impact Details', 'impact', 'list'), [
            'impact' => (object) $data,
        ]));
    }

    public function save(Request $request)
    {
        $payload = [
            'id' => $request->input('id'),
            'donation_type_id' => $request->input('donation_type_id'),
            'donation_id' => $request->input('donation_id'),
            'title' => $request->input('title'),
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'publish_date' => $request->input('publish_date'),
            'amount' => $request->input('amount'),
            'location' => $request->input('location'),
            'primary_image' => $request->input('primary_image'),
            'before_images' => array_values(array_filter($request->input('before_images', []))),
            'after_images' => array_values(array_filter($request->input('after_images', []))),
            'thankyou_video' => $request->input('thankyou_video'),
            'feedback_video' => $request->input('feedback_video'),
        ];

        return $this->jsonFromApi(
            $this->api->post('/impact/save', $payload),
            url('admin/impact/list'),
            'Impact saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/impact/delete', ['id' => $id]),
            url('admin/impact/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'donation_type_id' => '',
            'donation_id' => '',
            'title' => '',
            'short_description' => '',
            'description' => '',
            'publish_date' => '',
            'amount' => '',
            'location' => '',
            'primary_image' => '',
            'primary_image_path' => '',
            'before_images' => [],
            'before_images_path' => [],
            'after_images' => [],
            'after_images_path' => [],
            'thankyou_video' => '',
            'thankyou_video_path' => '',
            'feedback_video' => '',
            'feedback_video_path' => '',
            'is_published' => 1,
        ];
    }
}
