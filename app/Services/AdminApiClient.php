<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AdminApiClient
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('admin.api_base_url'), '/');
    }

    public function get(string $path, array $query = []): array
    {
        return $this->request('get', $path, ['query' => $query]);
    }

    public function post(string $path, array $data = []): array
    {
        return $this->request('post', $path, ['json' => $data]);
    }

    public function delete(string $path, array $data = []): array
    {
        return $this->request('delete', $path, ['json' => $data]);
    }

    public function upload(string $path, array $files, array $extra = []): array
    {
        $request = Http::acceptJson()->timeout(120);

        if ($token = $this->token()) {
            $request = $request->withToken($token);
        }

        foreach ($files as $key => $file) {
            if (is_array($file)) {
                foreach ($file as $single) {
                    $request = $request->attach('files[]', file_get_contents($single->getRealPath()), $single->getClientOriginalName());
                }
            } else {
                $request = $request->attach('files[]', file_get_contents($file->getRealPath()), $file->getClientOriginalName());
            }
        }

        foreach ($extra as $field => $value) {
            $request = $request->attach($field, (string) $value);
        }

        $response = $request->post($this->url($path));

        return $this->normalizeResponse($response);
    }

    protected function request(string $method, string $path, array $options = []): array
    {
        $request = Http::acceptJson()->timeout(60);

        if ($token = $this->token()) {
            $request = $request->withToken($token);
        }

        $response = match ($method) {
            'get' => $request->get($this->url($path), $options['query'] ?? []),
            'post' => $request->post($this->url($path), $options['json'] ?? []),
            'delete' => $request->delete($this->url($path), $options['json'] ?? []),
            default => $request->get($this->url($path)),
        };

        return $this->normalizeResponse($response);
    }

    protected function normalizeResponse(Response $response): array
    {
        $body = $response->json();

        if (! is_array($body)) {
            $body = [
                'success' => false,
                'error' => 'Invalid API response',
            ];
        }

        $body['_http_status'] = $response->status();

        if ($response->status() === 401) {
            Session::forget([config('admin.session_token_key'), config('admin.session_user_key')]);
            $body['success'] = false;
            $body['error'] = $body['error'] ?? 'Session expired. Please login again.';
            $body['_unauthorized'] = true;
        }

        return $body;
    }

    protected function token(): ?string
    {
        return Session::get(config('admin.session_token_key'));
    }

    protected function url(string $path): string
    {
        return $this->baseUrl . '/' . ltrim($path, '/');
    }
}
