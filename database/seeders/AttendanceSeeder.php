<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $today = Carbon::today()->toDateString();

        // Example attendance records
        $attendances = [
            [
                'staff_id' => 1,
                'date' => $today,
                'clock_in_time' => '08:00:00',
                'clock_out_time' => '17:00:00',
                'status' => 'present',
                'notes' => 'On time',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'staff_id' => 2,
                'date' => $today,
                'clock_in_time' => '08:30:00',
                'clock_out_time' => '17:15:00',
                'status' => 'late',
                'notes' => 'Traffic delay',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'staff_id' => 3,
                'date' => $today,
                'clock_in_time' => null,
                'clock_out_time' => null,
                'status' => 'absent',
                'notes' => 'Sick leave',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
        ];

        DB::table('attendances')->insert($attendances);
    }
}
