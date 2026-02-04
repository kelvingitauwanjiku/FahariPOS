<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Product;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Jogoo Maize Flour - 2kg',
                'sku' => 'JGF-2KG',
                'barcode' => '6160000000106',
                'description' => 'Premium fortified maize flour for Ugali.',
                'brand_id' => 1,
                'category_id' => 1,
                'unit_id' => 1,
                'warehouse_id' => 1,
                'currency_id' => 1,
                'tax_id' => 2,
                'purchase_price' => 120,
                'selling_price' => 150,
                'stock' => 5000,
                'manufactured_date' => Carbon::now()->subDays(60),
                'shelf_life_days' => 365,
            ],
            [
                'name' => 'Brookside Fresh Milk - 500ml',
                'sku' => 'BFM-500ML',
                'barcode' => '6161101234567',
                'description' => 'Fresh pasteurized milk.',
                'brand_id' => 2,
                'category_id' => 2,
                'unit_id' => 1,
                'warehouse_id' => 1,
                'currency_id' => 1,
                'tax_id' => 2,
                'purchase_price' => 45,
                'selling_price' => 60,
                'stock' => 1200,
                'manufactured_date' => Carbon::now()->subDays(5),
                'shelf_life_days' => 14,
            ],
        ];

        foreach ($products as $data) {
            Product::create([
                'uuid' => (string) Str::uuid(),
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . Str::random(6),
                'sku' => $data['sku'],
                'barcode' => $data['barcode'],
                'description' => $data['description'],
                'brand_id' => $data['brand_id'],
                'category_id' => $data['category_id'],
                'unit_id' => $data['unit_id'],
                'warehouse_id' => $data['warehouse_id'],
                'currency_id' => $data['currency_id'],
                'tax_id' => $data['tax_id'],
                'purchase_price' => $data['purchase_price'],
                'selling_price' => $data['selling_price'],
                'stock' => $data['stock'],
                'manufactured_date' => $data['manufactured_date'],
                'shelf_life_days' => $data['shelf_life_days'],
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1,
            ]);
        }
    }
}
