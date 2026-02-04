<?php

namespace Database\Seeders;

use App\Models\Tax;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $taxes = [
            [
                'name' => 'Value Added Tax',
                'code' => 'VAT',
                'rate' => 16.00,
                'description' => 'Standard VAT applied to most goods and services in Kenya.',
            ],
            [
                'name' => 'Reduced VAT',
                'code' => 'VAT8',
                'rate' => 8.00,
                'description' => 'Reduced VAT applied to selected essential goods.',
            ],
            [
                'name' => 'Zero VAT',
                'code' => 'VAT0',
                'rate' => 0.00,
                'description' => 'Exempted or zero-rated goods.',
            ],
        ];

        DB::transaction(function () use ($taxes) {
            foreach ($taxes as $taxData) {
                Tax::create([
                    'name' => $taxData['name'],
                    'code' => $taxData['code'],
                    'rate' => $taxData['rate'],
                    'description' => $taxData['description'],
                    'is_active' => true,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]);
            }
        });

        $this->command->info('Taxes seeded successfully!');
    }
}
