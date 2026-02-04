<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaves = [
            [
                'staff_id' => 1,
                'type' => 'Annual',
                'start_date' => Carbon::parse('2025-12-01'),
                'end_date' => Carbon::parse('2025-12-05'),
                'total_days' => 5,
                'status' => 'approved',
                'approved_by' => 1,
                'reason' => 'Family vacation',
                'comments' => 'Enjoy your leave',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'staff_id' => 2,
                'type' => 'Sick',
                'start_date' => Carbon::parse('2025-11-15'),
                'end_date' => Carbon::parse('2025-11-17'),
                'total_days' => 3,
                'status' => 'approved',
                'approved_by' => 1,
                'reason' => 'Medical treatment',
                'comments' => 'Get well soon',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'staff_id' => 3,
                'type' => 'Casual',
                'start_date' => Carbon::parse('2025-11-20'),
                'end_date' => Carbon::parse('2025-11-21'),
                'total_days' => 2,
                'status' => 'pending',
                'approved_by' => null,
                'reason' => 'Personal matters',
                'comments' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('leaves')->insert($leaves);
    }
}
