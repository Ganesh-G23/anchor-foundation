<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ProfileController extends AdminFrontendController
{
    public function index()
    {
        $apiResponse = $this->api->get('/auth/me');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = array_merge($this->pageData('My Profile', 'profile'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]);

        return view('admin.profile', $data);
    }

    public function security()
    {
        $apiResponse = $this->api->get('/auth/me');
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = array_merge($this->pageData('Security', 'security'), [
            'details' => (object) ($this->apiData($apiResponse, 'data', []) ?? []),
        ]);

        return view('admin.security', $data);
    }

    public function save(Request $request)
    {
        $user = session(config('admin.session_user_key'), []);
        $userId = data_get($user, 'id');

        $validation = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        if ($validation->fails()) {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());

            return response()->json($this->response);
        }

        $payload = [
            'id' => $userId,
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => data_get($user, 'role_id'),
            'status' => data_get($user, 'status', 1),
        ];

        $apiResponse = $this->api->post('/users', $payload);

        if (($apiResponse['success'] ?? false) === true) {
            $meResponse = $this->api->get('/auth/me');
            if (($meResponse['success'] ?? false) === true) {
                Session::put(config('admin.session_user_key'), $meResponse['data']);
            }
        }

        return $this->jsonFromApi($apiResponse, url('admin/profile'), 'Profile updated');
    }

    public function changePassword(Request $request)
    {
        $user = session(config('admin.session_user_key'), []);

        $validation = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|confirmed|min:8',
        ]);

        if ($validation->fails()) {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());

            return response()->json($this->response);
        }

        $payload = [
            'id' => data_get($user, 'id'),
            'name' => data_get($user, 'name'),
            'email' => data_get($user, 'email'),
            'role_id' => data_get($user, 'role_id'),
            'status' => data_get($user, 'status', 1),
            'password' => $request->password,
        ];

        $apiResponse = $this->api->post('/users', $payload);

        return $this->jsonFromApi($apiResponse, url('admin/security'), 'Password changed');
    }
}
