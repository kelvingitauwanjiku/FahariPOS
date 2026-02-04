<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Staff;

class PayrollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch first 3 staff members
        $staffs = Staff::take(3)->get();

        $payrolls = [];

        foreach ($staffs as $staff) {
            $basicSalary = 50000; // Example fixed basic salary
            $allowances = 5000;
            $bonuses = 2000;
            $deductions = 1000;
            $taxes = 500;

            $netSalary = ($basicSalary + $allowances + $bonuses) - ($deductions + $taxes);

            $payrolls[] = [
                'staff_id' => $staff->id,
                'start_date' => '2025-11-01',
                'end_date' => '2025-11-25',
                'basic_salary' => $basicSalary,
                'allowances' => $allowances,
                'bonuses' => $bonuses,
                'deductions' => $deductions,
                'taxes' => $taxes,
                'net_salary' => $netSalary,
                'status' => 'paid',
                'payment_date' => now(),
                'created_by' => 1, // Assuming super admin user ID
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('payrolls')->insert($payrolls);
    }
}
