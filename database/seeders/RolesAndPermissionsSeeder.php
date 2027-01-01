<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{

public function run(): void
{
    // Reset cached roles and permissions
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    // Define system capabilities grouped by module (stored under default 'web' guard)
    $permissionsByGroup = [
        'dashboard' => ['view_dashboard'],
        'brands' => ['view_brands', 'create_brands','edit_brands','delete_brands'],
        'units' => ['view_units', 'create_units', 'edit_units', 'delete_units'],
        'categories' => ['view_categories', 'create_categories', 'edit_categories', 'delete_categories'],
        'products' => ['view_products', 'create_products', 'edit_products', 'delete_products'],
        'suppliers' => ['view_suppliers', 'create_suppliers', 'edit_suppliers', 'delete_suppliers'],
        'customers' => ['view_customers', 'create_customers', 'edit_customers', 'delete_customers'],
        'expenses' => ['view_expenses', 'create_expenses', 'edit_expenses', 'delete_expenses'],
        'warehouses' => ['view_warehouses', 'create_warehouses', 'edit_warehouses', 'delete_warehouses'],
        'stockManagement' => ['view_stock_management', 'create_stock_management', 'edit_stock_management', 'delete_stock_management'],
        'posTransactions' => ['view_pos_transactions', 'pos_overview_dashboard', 'view_pos', 'download_invoice','preview_invoice','print_invoice'],
        'invoices' => ['view_invoices', 'create_invoices', 'edit_invoices', 'delete_invoices'],
        'reports' => ['view_reports', 'view_stock_report', 'view_sales_report', 'view_purchase_report'],
        'sales' => ['view_sales', 'create_sales', 'edit_sales', 'delete_sales'],
        'purchases' => ['view_purchases', 'create_purchases','edit_purchases','delete_purchases'],
        'users' => ['view_users', 'create_users', 'edit_users', 'delete_users'],
        'permissions' => ['view_permissions', 'create_permissions', 'edit_permissions', 'delete_permissions'],
        'roles' => ['view_roles', 'create_roles', 'edit_roles', 'delete_roles'],
        'userSettings' => ['manage_settings','view_settings'],
        'websiteManagement' => ['view_website'],

    ];

    // Create Permissions
    foreach ($permissionsByGroup as $group => $permissions) {
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web'
            ]);
        }
    }

    // Create Master admin Role and assign all permissions
    $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    $adminRole->syncPermissions(Permission::all());

    // Create Manager Role and assign all permissions
    $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
    $managerRole->syncPermissions(Permission::all());

    // Create cashier Role with limited permissions
    $cashierRole = Role::firstOrCreate(['name' => 'cashier', 'guard_name' => 'web']);
    $cashierRole->syncPermissions(['view_pos_transactions','pos_overview_dashboard','view_sales', 'create_sales','view_pos']);


    // ========================================================
    // KITU KILICHOKUWA KINAPUNGUA (ASSIGNMENT LOGIC)
    // ========================================================

    // Mvute mtumiaji wa kwanza kabisa kwenye mfumo (Mwenye ID 1 ambaye ni wewe)
    $firstUser = User::first();

    if ($firstUser) {
        // Hakikisha column ya kawaida ya role inasoma 'admin' (herufi ndogo ili ilingane na Spatie)
        $firstUser->update(['role' => 'admin']);

        // Mpe jukumu la admin kupitia Spatie ili sasa hivi 'model_has_roles' ijae data
        $firstUser->assignRole($adminRole);
    }
}

}
