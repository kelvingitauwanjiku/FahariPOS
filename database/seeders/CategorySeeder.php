<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categoryData = [
            'Staple Foods' => [
                'description' => 'Essential food items like flour, rice, eggs, and pulses.',
                'total_products' => 350,
                'children' => [
                    ['name' => 'Maize Flour', 'description' => 'Ugali flour (e.g., Jogoo Unga)', 'total_products' => 120],
                    ['name' => 'Wheat Flour', 'description' => 'Chapati, mandazi, and baking flour', 'total_products' => 80],
                    ['name' => 'Rice & Grains', 'description' => 'Packaged rice, beans, and lentils', 'total_products' => 100],
                    ['name' => 'Eggs', 'description' => 'Chicken eggs in trays or packs (6, 12, 30)', 'total_products' => 50],
                ]
            ],
            'Cooking Oil & Fats' => [
                'description' => 'Edible oils, cooking fats, and margarine.',
                'total_products' => 180,
                'children' => [
                    ['name' => 'Liquid Cooking Oils', 'description' => 'Sunflower, corn, and vegetable oils', 'total_products' => 100],
                    ['name' => 'Cooking Fats & Margarine', 'description' => 'Solid fats, spreads, and margarine', 'total_products' => 80],
                ]
            ],
            'Beverages' => [
                'description' => 'Non-alcoholic drinks including soft drinks, water, and juices.',
                'total_products' => 420,
                'children' => [
                    ['name' => 'Soft Drinks', 'description' => 'Carbonated beverages (e.g., Coca-Cola)', 'total_products' => 200],
                    ['name' => 'Mineral Water', 'description' => 'Bottled drinking water', 'total_products' => 100],
                    ['name' => 'Juices & Nectars', 'description' => 'Packaged fruit juices', 'total_products' => 120],
                ]
            ],
            'Seasoning & Spices' => [
                'description' => 'Flavor enhancers, bouillon cubes (e.g., Royco), salt, and powdered spices.',
                'total_products' => 250,
                'children' => []
            ],
            'Dairy Products' => [
                'description' => 'Milk, yogurt, cheese, butter, and spreads (e.g., Nestle, Blue Band).',
                'total_products' => 150,
                'children' => []
            ],
            'Personal Care' => [
                'description' => 'Hygiene and grooming items like soap, toothpaste, and shavers (e.g., Bic).',
                'total_products' => 500,
                'children' => []
            ],
            'Household Cleaning' => [
                'description' => 'Detergents, disinfectants, and general home cleaning supplies.',
                'total_products' => 300,
                'children' => []
            ],
            'Stationery' => [
                'description' => 'Writing instruments, paper, and office supplies.',
                'total_products' => 150,
                'children' => []
            ],
        ];

        $parentIds = [];

        DB::transaction(function () use ($categoryData, &$parentIds) {

            // --- PASS 1: Seed Parent Categories ---
            foreach ($categoryData as $name => $data) {
                $category = Category::create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => $data['description'],
                    'is_active' => true,
                    'total_products' => $data['total_products'],
                    'parent_id' => null,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]);
                $parentIds[$name] = $category->id;
            }

            // --- PASS 2: Seed Child Categories ---
            foreach ($categoryData as $parentName => $data) {
                $parentId = $parentIds[$parentName];

                foreach ($data['children'] as $child) {
                    Category::create([
                        'name' => $child['name'],
                        'slug' => Str::slug($child['name']),
                        'description' => $child['description'],
                        'is_active' => true,
                        'total_products' => $child['total_products'],
                        'parent_id' => $parentId,
                        'created_by' => 1,
                        'updated_by' => 1,
                    ]);
                }
            }
        });

        $this->command->info('Categories seeded successfully!');
    }
}
