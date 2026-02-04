<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class ListCriticalProducts extends Command
{
    protected $signature = 'app:list-critical-products {--days=7 : Number of days to check for expiry}';
    protected $description = 'List all critical products using Model Scopes';

    public function handle()
    {
        $days = (int) $this->option('days');

        // Clean & Advanced: Using the scopes we defined in the Product Model
        $criticalProducts = Product::lowStock()
            ->orWhere(fn($q) => $q->expiringSoon($days))
            ->orderBy('stock', 'asc')
            ->orderBy('expiry_date', 'asc')
            ->get();

        if ($criticalProducts->isEmpty()) {
            $this->info('✅ No critical products found. Inventory is healthy!');
            return 0;
        }

        $this->table(
            ['ID', 'Name', 'SKU', 'Stock', 'Alert Qty', 'Expiry Date', 'Status'],
            $criticalProducts->map(fn($p) => [
                $p->id,
                $p->name,
                $p->sku,
                $p->stock,
                $p->alert_quantity,
                $p->expiry_date ? $p->expiry_date->format('Y-m-d') : '-',
                strtoupper(str_replace('_', ' ', $p->stock_status)),
            ])->toArray()
        );

        $this->warn("⚠️  Total critical products requiring attention: {$criticalProducts->count()}");
        return 0;
    }
}
