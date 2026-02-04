<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Carbon\Carbon;

class DeactivateExpiredProducts extends Command
{
    protected $signature = 'products:deactivate-expired';
    protected $description = 'Deactivate expired products automatically';

    public function handle(): int
    {
        // Find products that are expired but still marked as active
        $count = Product::active() // Uses your scope
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', Carbon::today())
            ->update([
                'is_active' => false,
                'stock_status' => 'out_of_stock', // Updated for your enum
            ]);

        $count > 0
            ? $this->warn("⚡ {$count} expired products have been deactivated.")
            : $this->info("✅ No expired products found to deactivate.");

        return Command::SUCCESS;
    }
}
