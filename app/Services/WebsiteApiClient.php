<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebsiteApiClient
{
    public function get(string $path, array $query = []): array
    {
        return $this->request('get', $path, $query);
    }

    public function post(string $path, array $data = []): array
    {
        return $this->request('post', $path, $data);
    }

    protected function request(string $method, string $path, array $payload = []): array
    {
        $path = ltrim($path, '/');

        try {
            $pending = Http::baseUrl(config('website.api_base_url'))
                ->timeout(20)
                ->acceptJson();

            $response = $method === 'post'
                ? $pending->asJson()->post($path, $payload)
                : $pending->get($path, $payload);

            $json = $response->json();

            if (!is_array($json)) {
                Log::warning('Website API returned non-JSON response', [
                    'path' => $path,
                    'status' => $response->status(),
                ]);

                return ['success' => false, 'data' => [], 'error' => 'Invalid API response'];
            }

            return $json;
        } catch (Throwable $e) {
            Log::error('Website API request failed: ' . $e->getMessage(), [
                'path' => $path,
                'method' => $method,
            ]);

            return [
                'success' => false,
                'data' => [],
                'error' => 'Unable to load data at this time.',
            ];
        }
    }
}
