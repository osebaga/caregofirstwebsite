<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $role = $request->role;

        $query = User::with(['warehouse']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('email', 'LIKE', '%' . $search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $search . '%')
                    ->orWhere('identification_number', 'LIKE', '%' . $search . '%');
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $warehouses = Warehouse::all();

        return view('users.index', compact('users', 'search', 'role', 'warehouses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prefix' => ['nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'identification_type' => ['nullable', 'string', 'max:100'],
            'identification_number' => ['nullable', 'string', 'max:100'],
            'role' => ['required', 'string'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'status' => ['required', 'boolean'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // Password ni lazima wakati wa kuunda
        ]);

        $roleName = strtolower(trim($request->role));

        $user = User::create([
            'prefix' => $request->prefix,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'identification_type' => $request->identification_type,
            'identification_number' => $request->identification_number,
            'role' => $roleName,
            'warehouse_id' => $request->warehouse_id,
            'is_active' => $request->status,
            'password' => Hash::make($request->password),
        ]);

        // ==========================================
        // LOGIC MPYA YA SPATIE ROLE ASSIGNMENT (STORE)
        // ==========================================
        // Mkabidhi jukumu jipya mtumiaji huyu kwenye meza ya Spatie
        $user->assignRole($roleName);

        return redirect()->back()->with('success', 'New user account created successfully.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'prefix' => ['nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'identification_type' => ['nullable', 'string', 'max:100'],
            'identification_number' => ['nullable', 'string', 'max:100'],
            'role' => ['required', 'string'], // Mfano: 'admin', 'manager', 'cashier'
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'status' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Badilisha herufi kuwa ndogo ili zilingane na Spatie (e.g., ADMIN -> admin)
        $roleName = strtolower(trim($request->role));

        $user->prefix = $request->prefix;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->identification_type = $request->identification_type;
        $user->identification_number = $request->identification_number;
        $user->role = $roleName; // Inahifadhi kwenye column ya users table
        $user->warehouse_id = $request->warehouse_id;
        $user->is_active = $request->status;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // ==========================================
        // LOGIC MPYA YA SPATIE ROLE ASSIGNMENT (UPDATE)
        // ==========================================
        // syncRoles inaondoa role zote za zamani za user huyu na kuweka hii mpya pekee
        $user->syncRoles([$roleName]);

        // Safisha cache ili mabadiliko yaanze kufanya kazi papo hapo kwenye sidebar yake
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->back()->with('success', 'User account updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $userId = Auth::id();
        if ($userId == $user->id) {
            return redirect()->back()->with('error', 'Action denied. You cannot delete your own active session.');
        }
        $user->delete();
        return redirect()->back()->with('success', 'User account removed successfully.');
    }
}
