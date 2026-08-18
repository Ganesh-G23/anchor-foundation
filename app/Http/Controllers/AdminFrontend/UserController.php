<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class UserController extends AdminFrontendController
{
    protected string $apiPath = '/users';

    public function list(Request $request)
    {
        $apiResponse = $this->api->get($this->apiPath, $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.user.list', array_merge($this->pageData('User', 'users', 'list'), [
            'rows' => $data['list'] ?? [],
        ]));
    }

    public function add()
    {
        return view('admin.user.form', array_merge($this->pageData('User', 'users', 'list'), [
            'details' => (object) $this->defaultFormValues(),
            'modules' => $this->fetchModules(),
            'roles' => $this->fetchRoles(),
            'permissionsByModule' => [],
            'formAction' => url('admin/user/save'),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get($this->apiPath . '/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        $permissions = $data['user_permissions'] ?? $data['userPermissions'] ?? [];

        return view('admin.user.form', array_merge($this->pageData('User', 'users', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'modules' => $this->fetchModules(),
            'roles' => $this->fetchRoles(),
            'permissionsByModule' => $this->mapPermissionsByModule($permissions),
            'formAction' => url('admin/user/save'),
        ]));
    }

    public function detail($id)
    {
        $apiResponse = $this->api->get($this->apiPath . '/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.user.detail', array_merge($this->pageData('User Details', 'users', 'list'), [
            'details' => (object) (is_array($data) ? $data : []),
        ]));
    }

    public function save(Request $request)
    {
        $permissions = $request->input('permissions', []);
        if (is_string($permissions)) {
            $permissions = json_decode($permissions, true) ?: [];
        }

        $payload = [
            'id' => $request->input('id'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'role_id' => $request->input('role_id'),
            'status' => (int) $request->input('status', 1),
            'permissions' => $permissions,
        ];

        if ($request->filled('password')) {
            $payload['password'] = $request->input('password');
        }

        return $this->jsonFromApi(
            $this->api->post($this->apiPath, $payload),
            url('admin/user/list'),
            'User saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete($this->apiPath . '/' . $id),
            url('admin/user/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'name' => '',
            'email' => '',
            'password' => '',
            'role_id' => '',
            'status' => '1',
        ];
    }

    protected function fetchModules(): array
    {
        $apiResponse = $this->api->get('/common/modules');
        $list = $this->apiData($apiResponse, 'data', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }

    protected function fetchRoles(): array
    {
        $apiResponse = $this->api->get('/common/roles');
        $list = $this->apiData($apiResponse, 'data', []);

        return collect(is_array($list) ? $list : [])
            ->map(fn ($item) => is_array($item) ? $item : (array) $item)
            ->values()
            ->all();
    }

    protected function mapPermissionsByModule(array $permissions): array
    {
        $mapped = [];
        foreach ($permissions as $permission) {
            $permission = is_array($permission) ? $permission : (array) $permission;
            $moduleId = (int) ($permission['module_id'] ?? 0);
            if ($moduleId) {
                $mapped[$moduleId] = $permission;
            }
        }

        return $mapped;
    }
}
