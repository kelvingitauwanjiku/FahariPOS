<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserAuditLogsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $logs = [
            [
                'user_id' => 1,
                'event' => 'login',
                'ip_address' => '196.200.10.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0)',
                'details' => 'User logged in successfully',
            ],
            [
                'user_id' => 2,
                'event' => 'failed_login',
                'ip_address' => '196.200.10.2',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0)',
                'details' => 'Invalid password attempt',
            ],
            [
                'user_id' => 3,
                'event' => 'profile_update',
                'ip_address' => '196.200.10.3',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0)',
                'details' => 'Updated profile photo and address',
            ],
        ];

        foreach ($logs as &$log) {
            $log['created_at'] = now();
            $log['updated_at'] = now();
        }

        DB::table('user_audit_logs')->insert($logs);
    }
}
