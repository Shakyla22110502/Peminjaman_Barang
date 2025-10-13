<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * @group Role
 * 
 * Manajemen Role (Level akses) + assign permission
 */
class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return response()->json($roles);
    }

    public function show($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        return response()->json($role);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|unique:roles,name',
            'permissions' => 'array',
        ]);

        $role = Role::create([
            'name'       => $request->name,
            'guard_name' => 'api',
        ]);

        if ($request->filled('permissions')) {
            $permissions = Permission::whereIn('name', $request->permissions)
                ->orWhereIn('id', $request->permissions)
                ->get();
            $role->syncPermissions($permissions);
        }

        return response()->json([
            'message' => 'Role created',
            'role'    => $role->load('permissions')
        ]);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name'        => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'array',
        ]);

        $role->update([
            'name'       => $request->name,
            'guard_name' => 'api',
        ]);

        // Ambil permission berdasarkan ID atau name
        if ($request->filled('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)
                ->orWhereIn('name', $request->permissions)
                ->get();
            $role->syncPermissions($permissions);
        } else {
            $role->syncPermissions([]);
        }

        return response()->json([
            'message' => 'Role updated',
            'role'    => $role->load('permissions')
        ]);
    }


    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return response()->json(['message' => 'Role deleted']);
    }

    public function onlyNames()
    {
        $role = Role::pluck('name');
        return response()->json($role);
    }
}
