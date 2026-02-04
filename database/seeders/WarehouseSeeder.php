<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouses = [
            [
                'name' => 'Main Warehouse',
                'code' => 'MAIN',
                'location' => 'Central Store Location',
                'description' => 'Primary warehouse for bulk storage of all items.',
                'capacity' => 50000,
            ],
            [
                'name' => 'Market Warehouse',
                'code' => 'MARKET',
                'location' => 'Market Storefront Location',
                'description' => 'Secondary warehouse near the market for quick sales and restocking.',
                'capacity' => 10000,
            ],
        ];

        DB::transaction(function () use ($warehouses) {
            foreach ($warehouses as $data) {
                Warehouse::create([
                    'name' => $data['name'],
                    'code' => $data['code'],
                    'location' => $data['location'],
                    'description' => $data['description'],
                    'capacity' => $data['capacity'],
                    'is_active' => true,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]);
            }
        });

        $this->command->info('Warehouses seeded successfully!');
    }
}
