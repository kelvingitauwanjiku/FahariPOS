<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Product([
            'name'            => $row['name'],
            'sku'             => $row['sku'] ?? 'SKU-' . strtoupper(Str::random(8)),
            'purchase_price'  => $row['purchase_price'] ?? 0,
            'selling_price'   => $row['selling_price'] ?? 0,
            'stock'           => $row['stock'] ?? 0,
            'alert_quantity'  => $row['alert_quantity'] ?? 5,
            'expiry_date'     => $row['expiry_date'] ?? null,
            'is_active'       => true,
        ]);
    }
}
