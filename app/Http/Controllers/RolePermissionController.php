<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('role_permissions.roles', compact('roles', 'permissions'));
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array'
        ]);

        $roleName = strtolower(trim($request->name));
        $role = Role::create(['name' => $roleName, 'guard_name' => 'web']);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->back()->with('success', "Role ya '{$roleName}' imeundwa!");
    }

    // --- MANTIKI MPYA: UPDATE ROLE & PERMISSIONS ---
    public function updateRole(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $id,
            'permissions' => 'nullable|array'
        ]);

        $roleName = strtolower(trim($request->name));
        $role->update(['name' => $roleName]);

        // Husisha permissions mpya zilizochaguliwa (za zamani zinafutwa kiotomatiki)
        $permissions = $request->input('permissions', []);
        $role->syncPermissions($permissions);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->back()->with('success', "Jukumu la '{$roleName}' limesasishwa kikamilifu!");
    }

    public function permissionsIndex()
    {
        $permissions = Permission::all();
        return view('role_permissions.permissions', compact('permissions'));
    }

    public function storePermission(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:permissions,name']);
        $permissionName = strtolower(str_replace(' ', '_', trim($request->name)));

        Permission::create(['name' => $permissionName, 'guard_name' => 'web']);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->back()->with('success', "Permission ya '{$permissionName}' imeongezwa!");
    }

    // --- MANTIKI MPYA: UPDATE PERMISSION ---
    public function updatePermission(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:permissions,name,' . $id
        ]);

        $permissionName = strtolower(str_replace(' ', '_', trim($request->name)));
        $permission->update(['name' => $permissionName]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->back()->with('success', "Permission imebadilishwa kuwa '{$permissionName}'!");
    }

    public function destroyRole($id)
    {
        $role = Role::findOrFail($id);

        // Kuzuia kufuta majukumu makuu ya mfumo kimakosa
        if (in_array($role->name, ['admin', 'manager', 'cashier'])) {
            return redirect()->back()->with('error', "Huwezi kufuta jukumu kuu la mfumo ({$role->name})!");
        }

        $role->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->back()->with('success', "Jukumu limemfutwa kikamilifu!");
    }

    // --- MANTIKI MPYA: FUTA PERMISSION ---
    public function destroyPermission($id)
    {
        $permission = Permission::findOrFail($id);
        $permissionName = $permission->name;

        $permission->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->back()->with('success', "Ruhusa ya '{$permissionName}' imefutwa kwenye mfumo!");
    }
}
