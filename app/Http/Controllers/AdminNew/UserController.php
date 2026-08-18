<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $users = User::select('id', 'name', 'email', 'role', 'status')
                ->with(['userPermissions.module'])
                ->get();

            $data = [
                'list' => $users,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function save(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->id;

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id . ',id',
                'role_id' => 'required',
                'password' => $id ? 'nullable|string|min:8' : 'required|string|min:8',
                'status' => 'required|in:0,1',
            ]);

            if ($id) {
                $user = User::find($id);
                if (!$user) throw new ApiStatusZeroException('User not found');
            } else {
                $user = new User();
            }

            $user->name = $request->name;
            $user->email = $request->email;
            $user->role_id = $request->role_id;
            $user->status = $request->status;
            if ($request->password) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            if ($request->permissions) {
                $user->userPermissions()->delete();
                foreach ($request->permissions as $permission) {
                    $permissionArr['user_id'] = $user->id;
                    $permissionArr['module_id'] = $permission['module_id'];
                    $permissionArr['can_create'] = $permission['can_create'] ?? 0;
                    $permissionArr['can_read'] = $permission['can_read'] ?? 0;
                    $permissionArr['can_update'] = $permission['can_update'] ?? 0;
                    $permissionArr['can_delete'] = $permission['can_delete'] ?? 0;
                    $permissionArr['can_import'] = $permission['can_import'] ?? 0;
                    $permissionArr['can_export'] = $permission['can_export'] ?? 0;
                    $user->userPermissions()->create($permissionArr);
                }
            }

            $this->response['msg'] = 'User saved successfully';
            $this->response['data'] = $user;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $user = User::find($id);
            if (!$user) throw new ApiStatusZeroException('User not found');

            $user->load(['role', 'userPermissions.module']);

            $this->response['data'] = $user;
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            if (!$user = User::find($id)) throw new ApiStatusZeroException('User not found');

            $user->userPermissions()->delete();
            $user->delete();

            $this->response['msg'] = 'User deleted successfully';
            return response()->json($this->response);
        });
    }
}
