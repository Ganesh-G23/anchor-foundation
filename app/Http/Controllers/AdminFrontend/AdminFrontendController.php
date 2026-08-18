<?php

namespace App\Http\Controllers\AdminFrontend;

use App\Http\Controllers\Controller;
use App\Services\AdminApiClient;
use Illuminate\Http\JsonResponse;

abstract class AdminFrontendController extends Controller
{
    use AdminCrudViews;

    protected AdminApiClient $api;

    public function __construct(AdminApiClient $api)
    {
        $this->api = $api;
    }

    protected function pageData(string $title, string $activeTab, string $subActiveTab = ''): array
    {
        return [
            'title' => $title,
            'active_tab' => $activeTab,
            'sub_active_tab' => $subActiveTab,
        ];
    }

    protected function unauthorizedRedirect()
    {
        return redirect('admin/login');
    }

    protected function ensureAuthorized(array $response)
    {
        if ($response['_unauthorized'] ?? false) {
            return $this->unauthorizedRedirect();
        }

        return null;
    }

    protected function apiData(array $response, string $key = 'data', $default = null)
    {
        if (($response['_unauthorized'] ?? false) === true) {
            return $default;
        }

        if (($response['success'] ?? false) !== true && ($response['_http_status'] ?? 200) >= 400) {
            return $default;
        }

        $data = data_get($response, $key, $default);

        return $data ?? $default;
    }

    protected function jsonFromApi(array $apiResponse, ?string $redirectUrl = null, ?string $successMsg = null): JsonResponse
    {
        if ($apiResponse['_unauthorized'] ?? false) {
            $this->response['error'] = $apiResponse['error'] ?? 'Session expired. Please login again.';
            $this->response['redirect_url'] = url('admin/login');

            return response()->json($this->response);
        }

        if (($apiResponse['success'] ?? false) === true) {
            $this->response['status'] = 1;
            $this->response['success'] = true;
            $this->response['msg'] = $successMsg ?? ($apiResponse['msg'] ?? 'Saved successfully.');
            $this->response['data'] = $apiResponse['data'] ?? [];
            if ($redirectUrl) {
                $this->response['redirect_url'] = $redirectUrl;
            }

            return response()->json($this->response);
        }

        $this->response['status'] = 0;
        $this->response['success'] = false;

        if (! empty($apiResponse['errors'])) {
            $this->response['error_array'] = $this->normalizeApiErrors($apiResponse['errors']);
        } else {
            $this->response['error'] = $apiResponse['error'] ?? 'Something went wrong.';
        }

        return response()->json($this->response);
    }

    protected function listRows(array $apiResponse): array
    {
        $data = $this->apiData($apiResponse, 'data', []);

        if (isset($data['list']) && is_array($data['list'])) {
            return $data;
        }

        if (is_array($data)) {
            return [
                'list' => $data,
                'page' => 1,
                'total_pages' => 1,
                'total' => count($data),
                'search' => '',
            ];
        }

        return [
            'list' => [],
            'page' => 1,
            'total_pages' => 1,
            'total' => 0,
            'search' => '',
        ];
    }

    protected function normalizeApiErrors(array $errors): array
    {
        $normalized = [];

        foreach ($errors as $field => $message) {
            if (is_array($message)) {
                $normalized[$field] = $message[0] ?? '';
            } else {
                $normalized[$field] = (string) $message;
            }
        }

        return $normalized;
    }
}
