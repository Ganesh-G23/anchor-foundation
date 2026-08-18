<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class CommonController extends AdminFrontendController
{
    public function uploadFiles(Request $request)
    {
        $files = $request->file('files', []);
        if (empty($files)) {
            $this->response['error'] = 'Please upload at least one file.';

            return response()->json($this->response);
        }

        $apiResponse = $this->api->upload('/common/upload-files', ['files' => $files]);

        if (($apiResponse['success'] ?? false) === true) {
            $list = data_get($apiResponse, 'data.list', data_get($apiResponse, 'data', []));
            $mapped = [];
            foreach ($list as $item) {
                $mapped[] = [
                    'fileName' => $item['filename'] ?? $item['fileName'] ?? '',
                    'path' => $item['path'] ?? '',
                ];
            }

            $this->response['status'] = 1;
            $this->response['msg'] = $apiResponse['msg'] ?? 'Uploaded successfully.';
            $this->response['data'] = $mapped;

            return response()->json($this->response);
        }

        return $this->jsonFromApi($apiResponse);
    }

    public function blogTagList()
    {
        $apiResponse = $this->api->get('/common/blog-taglist');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }

    public function eventCategoryList()
    {
        $apiResponse = $this->api->get('/common/event-category-list', request()->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }

    public function eventTagList()
    {
        $apiResponse = $this->api->get('/common/event-tag-list', request()->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }

    public function moduleList()
    {
        $apiResponse = $this->api->get('/common/modules');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }

    public function roleList()
    {
        $apiResponse = $this->api->get('/common/roles');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }

    public function initiativeList()
    {
        $apiResponse = $this->api->get('/common/initiative-list', request()->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }

    public function bannerTypes()
    {
        $apiResponse = $this->api->get('/common/banner-types');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
    }
}
