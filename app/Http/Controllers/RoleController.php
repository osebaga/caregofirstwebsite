<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of the roles alongside grouped permissions.
     */
    public function index()
    {
        // Fetch all roles with their assigned Spatie permissions
        $roles = Role::with('permissions')->get();

        // Group permissions dynamically by extracting the string before the underscore (_)
        $permissionsGrouped = Permission::all()->groupBy(function($item) {
            $parts = explode('_', $item->name);
            return count($parts) > 1 ? $parts[1] : 'general';
        });

        return view('roles.index', compact('roles', 'permissionsGrouped'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:roles,name'],
        ]);

        Role::create([
            'name' => strtoupper($request->name),
            'guard_name' => 'web'
        ]);

        return redirect()->back()->with('success', 'Spatie Role initialized successfully.');
    }

    /**
     * Update the permission matrix for a specific role.
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        if ($role->name === 'admin') {
            return redirect()->back()->with('error', 'Master Admin role protections cannot be overwritten.');
        }

        // Spatie's native function handles mapping form input permissions names array cleanly
        $role->syncPermissions($request->input('permissions', []));

        return redirect()->back()->with('success', 'Spatie authorization grid matrix synced successfully.');
    }
}
