<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Staff;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $manager = Staff::first(); // Use first staff as manager

        $departments = [
            [
                'name' => 'Human Resources',
                'code' => 'HR',
                'description' => 'Handles employee relations, recruitment, and training',
                'status' => 'active',
                'location' => 'Head Office',
                'budget' => 100000,
                'created_by' => $manager?->user_id ?? 1,
                'updated_by' => $manager?->user_id ?? 1,
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Responsible for accounting, payroll, and budgeting',
                'status' => 'active',
                'location' => 'Head Office',
                'budget' => 150000,
                'created_by' => $manager?->user_id ?? 1,
                'updated_by' => $manager?->user_id ?? 1,
            ],
            [
                'name' => 'IT & Support',
                'code' => 'IT',
                'description' => 'Manages company IT infrastructure and support',
                'status' => 'active',
                'location' => 'Head Office',
                'budget' => 120000,
                'created_by' => $manager?->user_id ?? 1,
                'updated_by' => $manager?->user_id ?? 1,
            ],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // Optional sub-departments
        $hr = Department::where('code', 'HR')->first();
        if ($hr) {
            Department::create([
                'name' => 'Recruitment',
                'code' => 'HR-REC',
                'description' => 'Handles hiring and onboarding',
                'parent_id' => $hr->id,
                'manager_id' => $manager?->id,
                'status' => 'active',
                'location' => 'Head Office',
                'budget' => 50000,
                'created_by' => $manager?->user_id ?? 1,
                'updated_by' => $manager?->user_id ?? 1,
            ]);

            Department::create([
                'name' => 'Training & Development',
                'code' => 'HR-TD',
                'description' => 'Handles employee training programs',
                'parent_id' => $hr->id,
                'manager_id' => $manager?->id,
                'status' => 'active',
                'location' => 'Head Office',
                'budget' => 50000,
                'created_by' => $manager?->user_id ?? 1,
                'updated_by' => $manager?->user_id ?? 1,
            ]);
        }

        $this->command->info('Department seeding completed!');
    }
}
