<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class TestimonialController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/testimonial', array_merge($request->query(), ['per_page' => 1000]));
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->listRows($apiResponse);

        return view('admin.cms.testimonial.list', array_merge($this->pageData('Testimonials', 'cms', 'testimonial'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
        ]));
    }

    public function add()
    {
        return view('admin.cms.testimonial.form', array_merge($this->pageData('Add Testimonial', 'cms', 'testimonial'), [
            'details' => (object) ['status' => '1', 'rating' => '5'],
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get('/testimonial/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cms.testimonial.form', array_merge($this->pageData('Edit Testimonial', 'cms', 'testimonial'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]));
    }

    public function save(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/testimonial', $request->all()),
            url('admin/cms/testimonial/list'),
            'Testimonial saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/testimonial/' . $id),
            url('admin/cms/testimonial/list'),
            'Deleted successfully.'
        );
    }

    public function sequence(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/testimonial/sequence', ['order' => $request->input('order', [])]),
            null,
            'Testimonial order updated successfully.'
        );
    }
}
