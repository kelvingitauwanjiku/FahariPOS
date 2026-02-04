<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch role IDs dynamically by slug
        $roles = Role::pluck('id', 'slug')->toArray();

        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@rafikiistore.co.ke',
                'phone' => '+254700000001',
                'profile_photo' => null,
                'address' => 'Nairobi, Kenya',
                'password' => Hash::make('qwertyui'),
                'role_id' => $roles['super-admin'] ?? null,
                'is_active' => true,
                'is_online' => false,
                'is_admin' => true,
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@rafikiistore.co.ke',
                'phone' => '+254700000002',
                'profile_photo' => null,
                'address' => 'Nairobi, Kenya',
                'password' => Hash::make('qwertyui'),
                'role_id' => $roles['admin'] ?? null,
                'is_active' => true,
                'is_online' => false,
                'is_admin' => false,
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@rafikiistore.co.ke',
                'phone' => '+254700000003',
                'profile_photo' => null,
                'address' => 'Nairobi, Kenya',
                'password' => Hash::make('qwertyui'),
                'role_id' => $roles['manager'] ?? null,
                'is_active' => true,
                'is_online' => false,
                'is_admin' => false,
            ],
            [
                'name' => 'Staff User',
                'email' => 'staff@rafikiistore.co.ke',
                'phone' => '+254700000004',
                'profile_photo' => null,
                'address' => 'Nairobi, Kenya',
                'password' => Hash::make('qwertyui'),
                'role_id' => $roles['staff'] ?? null,
                'is_active' => true,
                'is_online' => false,
                'is_admin' => false,
            ],
        ];

        foreach ($users as &$user) {
            $user['created_at'] = now();
            $user['updated_at'] = now();
        }

        // Use upsert to prevent duplicate emails
        DB::table('users')->upsert(
            $users,
            ['email'], // unique by email
            ['name', 'phone', 'profile_photo', 'address', 'password', 'role_id', 'is_active', 'is_online', 'is_admin', 'updated_at']
        );
    }
}
