<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Services\WebsiteApiClient;

abstract class BaseWebsiteController extends Controller
{
    public function __construct(protected WebsiteApiClient $api)
    {
    }

    protected function dataOrEmpty(array $response): array
    {
        if (empty($response['success'])) {
            return [];
        }

        $data = $response['data'] ?? [];

        return is_array($data) ? $data : [];
    }

    protected function requireData(array $response, ?string $key = null): array
    {
        $data = $this->dataOrEmpty($response);

        if (empty($response['success']) || ($key !== null && empty($data[$key]))) {
            abort(404);
        }

        return $data;
    }
}
