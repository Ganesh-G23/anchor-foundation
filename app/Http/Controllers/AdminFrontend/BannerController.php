<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class BannerController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/banner/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->listRows($apiResponse);

        return view('admin.cms.banner.list', array_merge($this->pageData('Banners', 'cms', 'banner'), [
            'rows' => $data['list'] ?? [],
        ]));
    }

    public function add()
    {
        return view('admin.cms.banner.form', array_merge($this->pageData('Add Banner', 'cms', 'banner'), [
            'details' => (object) ['status' => '1'],
            'bannerTypes' => $this->bannerTypes(),
        ]));
    }

    public function edit(Request $request)
    {
        $apiResponse = $this->api->get('/banner/get', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        return view('admin.cms.banner.form', array_merge($this->pageData('Edit Banner', 'cms', 'banner'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
            'bannerTypes' => $this->bannerTypes(),
        ]));
    }

    public function save(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/banner/save', $request->all()),
            url('admin/cms/banner/list'),
            'Banner saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/banner/' . $id),
            url('admin/cms/banner/list'),
            'Deleted successfully.'
        );
    }

    public function sequence(Request $request)
    {
        return $this->jsonFromApi(
            $this->api->post('/banner/sequence', ['order' => $request->input('order', [])]),
            null,
            'Banner order updated successfully.'
        );
    }

    protected function bannerTypes(): array
    {
        $apiResponse = $this->api->get('/common/banner-types');
        $data = $this->apiData($apiResponse, 'data', []);

        if (isset($data['list']) && is_array($data['list'])) {
            return $data['list'];
        }

        return is_array($data) ? $data : [];
    }
}
