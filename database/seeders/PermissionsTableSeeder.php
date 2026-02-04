<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $modules = [
            'Dashboard'      => ['slug' => 'dashboard', 'actions' => ['view']],
            'HRM'            => ['slug' => 'department', 'actions' => 'all'],
            'Staff'          => ['slug' => 'staff', 'actions' => 'all'],
            // FIXED: Sidebar uses 'role_permissions.manage', routes use 'role-permissions'
            'Security'       => ['slug' => 'role_permissions', 'actions' => 'all'],
            'Attendance'     => ['slug' => 'attendance', 'actions' => 'all'],
            'Payroll'        => ['slug' => 'payroll', 'actions' => 'all'],
            'Leave'          => ['slug' => 'leave', 'actions' => 'all'],
            'Inventory'      => ['slug' => 'product', 'actions' => 'all'],
            'Warehouse'      => ['slug' => 'warehouse', 'actions' => 'all'],
            'Brands'         => ['slug' => 'brand', 'actions' => 'all'],
            'Categories'     => ['slug' => 'category', 'actions' => 'all'],
            // ADDED: Missing sub-inventory modules found in your web.php
            'Units'          => ['slug' => 'unit', 'actions' => 'all'],
            'Currencies'     => ['slug' => 'currency', 'actions' => 'all'],
            'Tax'            => ['slug' => 'tax-rate', 'actions' => 'all'],
            'Barcodes'       => ['slug' => 'barcode', 'actions' => 'all'],
            'Stock Count'    => ['slug' => 'stock-count', 'actions' => 'all'],

            'Purchases'      => ['slug' => 'purchase', 'actions' => 'all'],
            'Sales'          => ['slug' => 'sale', 'actions' => 'all'],
            'Sale Returns'   => ['slug' => 'sale_return', 'actions' => 'all'],
            'POS'            => ['slug' => 'pos', 'actions' => ['access', 'checkout', 'manage']],
            'People'         => ['slug' => 'customer', 'actions' => 'all'],
            'Suppliers'      => ['slug' => 'supplier', 'actions' => 'all'],
            'Finance'        => ['slug' => 'expense', 'actions' => 'all'],
            'Communication'  => ['slug' => 'messages', 'actions' => ['view', 'manage']],
            'Reports'        => ['slug' => 'reports', 'actions' => ['hrm', 'inventory', 'finance']],
            // ADDED: Settings and Invoices
            'Invoices'       => ['slug' => 'invoice', 'actions' => ['view']],
            'Settings'       => ['slug' => 'settings', 'actions' => ['manage']],
        ];

        $standardActions = ['access', 'index', 'create', 'edit', 'show', 'delete', 'manage'];
        $finalPermissions = [];

        foreach ($modules as $group => $data) {
            $actionsToCreate = ($data['actions'] === 'all') ? $standardActions : $data['actions'];

            foreach ($actionsToCreate as $action) {
                // Special handling for POS access slug to match your Middleware
                if ($data['slug'] === 'pos' && $action === 'access') {
                    $slug = 'access-pos';
                } else {
                    $slug = $data['slug'] . '.' . $action;
                }

                $finalPermissions[] = [
                    'group'       => $group,
                    'name'        => $group . ': ' . ucfirst($action),
                    'slug'        => $slug,
                    'description' => "Allows user to $action in $group module",
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }
        }

        foreach ($finalPermissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
