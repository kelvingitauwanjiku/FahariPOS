<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            // --- Core Transaction Info ---
            $table->string('invoice_no')->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Staff who created the sale
            $table->dateTime('sale_date');
            $table->string('reference')->nullable();

            // --- Status & Channel ---
            // Invoice State
            $table->enum('status', ['draft', 'completed', 'cancelled', 'returned'])->default('draft');
            // Payment State
            $table->enum('payment_status', ['pending', 'partial', 'paid'])->default('pending');
            $table->string('channel')->default('pos'); // pos, web, mobile

            // --- Financials ---
            $table->decimal('total_amount', 15, 2)->default(0); // Final Invoice Total
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('due_amount', 15, 2)->default(0);

            // Discount Details
            $table->decimal('discount', 15, 2)->default(0);
            $table->enum('discount_type', ['fixed', 'percent'])->default('fixed'); // New field

            $table->decimal('tax', 15, 2)->default(0);
            $table->integer('total_items')->default(0); // New field: Quick count of distinct items

            // Cost of Goods Sold (COGS) for profitability tracking
            $table->decimal('total_cost', 15, 2)->default(0); // New field

            // --- POS/System Info ---
            $table->foreignId('status_updated_by')->nullable()->constrained('users')->cascadeOnDelete(); // New field for audit
            $table->text('notes')->nullable();
            $table->string('device_id')->nullable(); // POS terminal or device
            $table->json('delivery_info')->nullable(); // Optional for delivery orders
            $table->json('metadata')->nullable(); // For future-proof data storage
            $table->boolean('is_synced')->default(true); // For offline POS syncing

            // --- Timestamps & Soft Deletes ---
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
