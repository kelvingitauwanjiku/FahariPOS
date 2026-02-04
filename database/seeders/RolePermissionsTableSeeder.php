<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Roles exist (Optional: Create them if they don't)
        $rolesToCreate = [
            ['name' => 'Super Admin', 'slug' => 'super-admin'],
            ['name' => 'Administrator', 'slug' => 'admin'],
        ];

        foreach ($rolesToCreate as $r) {
            Role::firstOrCreate(['slug' => $r['slug']], ['name' => $r['name']]);
        }

        // 2. Assign Permissions to Super Admin (EVERYTHING)
        $superAdmin = Role::where('slug', 'super-admin')->first();
        if ($superAdmin) {
            $allPermissionIds = Permission::pluck('id')->toArray();
            $superAdmin->permissions()->sync($allPermissionIds);
        }

        // 3. Assign Permissions to Admin (Limited / No Delete)
        $admin = Role::where('slug', 'admin')->first();
        if ($admin) {
            // Logic: Admins get everything EXCEPT delete permissions for security/role modules
            $adminPermissionIds = Permission::where('slug', 'dashboard.view')
                ->orWhere('slug', 'like', '%.access')
                ->orWhere('slug', 'like', '%.index')
                ->orWhere('slug', 'like', '%.create')
                ->orWhere('slug', 'like', '%.edit')
                ->orWhere('slug', 'like', '%.show')
                ->orWhere('slug', 'like', '%.manage') // Backward compatibility
                ->where('slug', 'not like', 'role-permissions.delete') // Protection
                ->pluck('id')
                ->toArray();

            $admin->permissions()->sync($adminPermissionIds);
        }
    }
}
