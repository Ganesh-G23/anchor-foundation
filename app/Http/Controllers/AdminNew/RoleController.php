<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $roles = Role::select('id', 'name', 'slug', 'status')->get();

            $data = [
                'list' => $roles,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function save(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'status' => 'required',
                'permissions' => 'required|array',
                'permissions.*.module_id' => 'required|exists:modules,id',
            ]);

            $id = $request->id;
            if ($id) {
                $role = Role::find($id);
                if (!$role) throw new ApiStatusZeroException('Role not found');
            } else {
                $role = new Role();
            }

            $role->name = $request->name;
            $role->slug = createSlug('roles', $request->name, $id);
            $role->status = $request->status;
            $role->save();

            $role->permissions()->delete();

            foreach ($request->permissions as $permission) {
                $role->permissions()->create([
                    'role_id' => $role->id,
                    'module_id' => $permission['module_id'],
                    'can_create' => $permission['can_create'] ?? 0,
                    'can_read' => $permission['can_read'] ?? 0,
                    'can_update' => $permission['can_update'] ?? 0,
                    'can_delete' => $permission['can_delete'] ?? 0,
                    'can_import' => $permission['can_import'] ?? 0,
                    'can_export' => $permission['can_export'] ?? 0,
                ]);
            }

            $this->response['msg'] = 'Role saved successfully';
            $this->response['data'] = $role;

            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $role = Role::select('id', 'name', 'slug', 'status')
                ->with(['permissions.module'])
                ->find($id);

            if (!$role) throw new ApiStatusZeroException('Role not found');

            $this->response['data'] = $role;
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            if (!$role = Role::find($id)) throw new ApiStatusZeroException('Role not found');

            $role->delete();

            $this->response['msg'] = 'Role deleted successfully';
            return response()->json($this->response);
        });
    }
}
