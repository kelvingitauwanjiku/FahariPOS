<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure roles exist
        $roles = Role::all();
        if ($roles->isEmpty()) {
            $this->command->info('Please seed roles before seeding staff.');
            return;
        }

        // Admin user
        $adminUser = User::first() ?: User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $roles->first()->id,
            'is_active' => true,
            'is_admin' => true,
        ]);

        $staffData = [
            [
                'first_name' => 'John',
                'middle_name' => 'A.',
                'last_name' => 'Doe',
                'staff_code' => 'STF001',
                'designation' => 'HR Manager',
                'role_id' => $roles->where('name', 'HR')->first()?->id ?? $roles->first()->id,
                'status' => 'active',
                'email' => 'john.doe@example.com',
                'phone' => '+254700000001',
                'dob' => '1985-05-15',
                'gender' => 'male',
                'marital_status' => 'married',
                'salary' => 5000.00,
                'employee_type' => 'full-time',
                'created_by' => $adminUser->id,
                'updated_by' => $adminUser->id,
            ],
            [
                'first_name' => 'Jane',
                'middle_name' => 'B.',
                'last_name' => 'Smith',
                'staff_code' => 'STF002',
                'designation' => 'Finance Manager',
                'role_id' => $roles->where('name', 'Finance')->first()?->id ?? $roles->first()->id,
                'status' => 'active',
                'email' => 'jane.smith@example.com',
                'phone' => '+254700000002',
                'dob' => '1987-09-20',
                'gender' => 'female',
                'marital_status' => 'single',
                'salary' => 5500.00,
                'employee_type' => 'full-time',
                'created_by' => $adminUser->id,
                'updated_by' => $adminUser->id,
            ],
            [
                'first_name' => 'Alice',
                'middle_name' => 'C.',
                'last_name' => 'Brown',
                'staff_code' => 'STF003',
                'designation' => 'Marketing Executive',
                'role_id' => $roles->first()->id,
                'status' => 'active',
                'email' => 'alice.brown@example.com',
                'phone' => '+254700000003',
                'dob' => '1990-03-10',
                'gender' => 'female',
                'marital_status' => 'single',
                'salary' => 4500.00,
                'employee_type' => 'full-time',
                'created_by' => $adminUser->id,
                'updated_by' => $adminUser->id,
            ],

        ];

        $createdStaff = [];

        foreach ($staffData as $data) {
            // Create linked user account
            $user = User::create([
                'name' => $data['first_name'] . ' ' . $data['last_name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role_id' => $data['role_id'],
                'is_active' => true,
                'is_admin' => false,
            ]);

            $data['user_id'] = $user->id;

            $staff = Staff::create($data);
            $createdStaff[] = $staff;
        }

        // Assign supervisors manually
        if (count($createdStaff) > 1) {
            $createdStaff[1]->supervisor_id = $createdStaff[0]->id; // Jane reports to John
            $createdStaff[1]->save();
        }

        $this->command->info('Staff seeding completed!');
    }
}
