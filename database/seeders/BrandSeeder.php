<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // List of brands for a mini supermarket (non-electronics)
        $brands = [
            ['name' => 'Coca-Cola', 'description' => 'The leading non-alcoholic beverage brand, widely consumed across Kenya.'],
            ['name' => 'Fayrouz', 'description' => 'Popular sparkling non-alcoholic malt beverage in Kenya.'],
            ['name' => 'Jogoo Unga', 'description' => 'Trusted maize flour (Ugali) brand from Unga Group.'],
            ['name' => 'Pembe Sugar', 'description' => 'Quality refined sugar used in households and small cafes.'],
            ['name' => 'Elianto', 'description' => 'Premium cooking oils, including sunflower and vegetable oils.'],
            ['name' => 'Kasuku', 'description' => 'Household margarine and cooking fat brand.'],
            ['name' => 'Royco', 'description' => 'Seasoning cubes and flavor enhancers for Kenyan dishes.'],
            ['name' => 'Bic', 'description' => 'Disposable pens, lighters, and shavers (stationery & small consumables).'],
            ['name' => 'Nestle', 'description' => 'Dairy products, powdered milk, and chocolates.'],
            ['name' => 'Blue Band', 'description' => 'Margarine and spreads for everyday cooking.'],
            ['name' => 'Tastic', 'description' => 'Premium rice brand popular in Kenyan households.'],
            ['name' => 'Tang', 'description' => 'Fruit flavored powdered drinks for families and children.'],
            ['name' => 'FarmFresh Eggs', 'description' => 'High-quality chicken eggs sold in trays and packs for households.'], // Eggs
        ];

        DB::transaction(function () use ($brands) {
            foreach ($brands as $brandData) {
                // Generate slug
                $brandData['slug'] = Str::slug($brandData['name']);

                // Randomized stock values
                $brandData['total_products'] = rand(5, 100);
                $brandData['total_stock'] = rand(5000, 500000);
                $brandData['total_sales'] = rand(1000, 100000);
                $brandData['is_active'] = true;

                // Mock logos
                $brandData['logo'] = Str::slug($brandData['name']) . '-logo.png';

                // Audit fields (assuming admin user ID = 1)
                $brandData['created_by'] = 1;
                $brandData['updated_by'] = 1;

                // Insert brand
                Brand::create($brandData);
            }
        });

        $this->command->info('Brands seeded successfully!');
    }
}
