<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Kilogram', 'symbol' => 'kg', 'description' => 'Weight in kilograms'],
            ['name' => 'Gram', 'symbol' => 'g', 'description' => 'Weight in grams'],
            ['name' => 'Liter', 'symbol' => 'L', 'description' => 'Volume in liters'],
            ['name' => 'Milliliter', 'symbol' => 'ml', 'description' => 'Volume in milliliters'],
            ['name' => 'Piece', 'symbol' => 'pcs', 'description' => 'Single unit or item'],
            ['name' => 'Pack', 'symbol' => 'pack', 'description' => 'Packaged items'],
            ['name' => 'Tray', 'symbol' => 'tray', 'description' => 'Tray of items, e.g., eggs'],
        ];

        DB::transaction(function () use ($units) {
            foreach ($units as $unitData) {
                Unit::create([
                    'name' => $unitData['name'],
                    'slug' => Str::slug($unitData['name']),
                    'symbol' => $unitData['symbol'],
                    'description' => $unitData['description'],
                    'is_active' => true,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]);
            }
        });

        $this->command->info('Units seeded successfully!');
    }
}
