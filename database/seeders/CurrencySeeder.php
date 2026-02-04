<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = [
            [
                'name' => 'Kenyan Shilling',
                'code' => 'KES',
                'symbol' => 'KSh',
                'description' => 'Local currency of Kenya',
            ],
            [
                'name' => 'US Dollar',
                'code' => 'USD',
                'symbol' => '$',
                'description' => 'United States Dollar',
            ],
            [
                'name' => 'Euro',
                'code' => 'EUR',
                'symbol' => '€',
                'description' => 'Euro currency',
            ],
        ];

        DB::transaction(function () use ($currencies) {
            foreach ($currencies as $currencyData) {
                Currency::create([
                    'name' => $currencyData['name'],
                    'code' => $currencyData['code'],
                    'symbol' => $currencyData['symbol'],
                    'description' => $currencyData['description'],
                    'is_active' => true,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]);
            }
        });

        $this->command->info('Currencies seeded successfully!');
    }
}
