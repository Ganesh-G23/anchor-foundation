<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthController extends AdminFrontendController
{
    public function login()
    {
        return view('admin.login');
    }

    public function verifyLogin(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validation->fails()) {
            $this->response['status'] = 0;
            $this->response['success'] = false;
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());

            return response()->json($this->response);
        }

        $apiResponse = $this->api->post('/auth/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if (($apiResponse['success'] ?? false) !== true) {
            $this->response['status'] = 0;
            $this->response['success'] = false;

            if (! empty($apiResponse['errors'])) {
                $this->response['error_array'] = $this->normalizeApiErrors($apiResponse['errors']);
            } else {
                $this->response['error'] = $apiResponse['error'] ?? 'Invalid email or password.';
            }

            return response()->json($this->response);
        }

        $token = data_get($apiResponse, 'data.access_token');
        $user = data_get($apiResponse, 'data.user', []);

        Session::put(config('admin.session_token_key'), $token);
        Session::put(config('admin.session_user_key'), $user);

        $meResponse = $this->api->get('/auth/me');
        if (($meResponse['success'] ?? false) === true) {
            Session::put(config('admin.session_user_key'), $meResponse['data'] ?? $user);
        }

        $this->response['status'] = 1;
        $this->response['success'] = true;
        $this->response['msg'] = 'Login successful...';
        $this->response['redirect_url'] = url('admin/dashboard');

        return response()->json($this->response);
    }

    public function logout()
    {
        Session::forget([config('admin.session_token_key'), config('admin.session_user_key')]);

        return redirect('admin/login');
    }
}
