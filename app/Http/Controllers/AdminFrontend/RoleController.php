<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class RoleController extends AdminFrontendController
{
    protected string $apiPath = '/roles';

    public function list(Request $request)
    {
        $apiResponse = $this->api->get($this->apiPath, $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.role.list', array_merge($this->pageData('Role', 'roles', 'list'), [
            'rows' => $data['list'] ?? [],
        ]));
    }

    public function add()
    {
        return view('admin.role.form', array_merge($this->pageData('Role', 'roles', 'list'), [
            'details' => (object) $this->defaultFormValues(),
            'modules' => $this->fetchModules(),
            'permissionsByModule' => [],
            'formAction' => url('admin/role/save'),
        ]));
    }

    public function edit($id)
    {
        $apiResponse = $this->api->get($this->apiPath . '/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.role.form', array_merge($this->pageData('Role', 'roles', 'list'), [
            'details' => (object) array_merge($this->defaultFormValues(), is_array($data) ? $data : []),
            'modules' => $this->fetchModules(),
            'permissionsByModule' => $this->mapPermissionsByModule($data['permissions'] ?? []),
            'formAction' => url('admin/role/save'),
        ]));
    }

    public function get($id)
    {
        $apiResponse = $this->api->get($this->apiPath . '/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return response()->json(['success' => false, 'error' => 'Session expired. Please login again.']);
        }

        return response()->json($apiResponse);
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
            'status' => $request->input('status', 1),
            'permissions' => $permissions,
        ];

        return $this->jsonFromApi(
            $this->api->post($this->apiPath, $payload),
            url('admin/role/list'),
            'Role saved successfully.'
        );
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete($this->apiPath . '/' . $id),
            url('admin/role/list'),
            'Deleted successfully.'
        );
    }

    protected function defaultFormValues(): array
    {
        return [
            'id' => '',
            'name' => '',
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
