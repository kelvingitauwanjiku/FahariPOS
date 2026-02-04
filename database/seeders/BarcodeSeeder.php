<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barcode;
use App\Models\Product;

class BarcodeSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * Always fetch the product first
         * NEVER hardcode product_id blindly
         */
        $product = Product::where('sku', 'JGF-2KG')->first();

        if (!$product) {
            $this->command->warn('Product JGF-2KG not found. Barcode seeding skipped.');
            return;
        }

        Barcode::create([
            'product_id' => $product->id, // ✅ REQUIRED FIX
            'code' => '6160000000106',
            'type' => 'EAN-13',
            'description' => 'Barcode for Standard Maize Flour - 2kg Bag.',
            'is_active' => true,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
