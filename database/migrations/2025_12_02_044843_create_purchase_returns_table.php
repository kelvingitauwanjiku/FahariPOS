<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // -----------------------------
        // PURCHASE RETURNS TABLE
        // -----------------------------
        Schema::create('purchase_returns', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();

            // Return identifiers
            $table->string('return_no')->unique();
            $table->date('return_date');

            // Financials
            $table->decimal('total_return_amount', 15, 2)->default(0);
            $table->decimal('total_refunded', 15, 2)->default(0);

            // Workflow
            $table->enum('status', ['draft', 'approved', 'refunded', 'closed'])->default('draft');
            $table->string('reason_type')->nullable(); // damaged, expired, wrong item
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->string('refund_method')->nullable(); // cash, bank, credit

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });

        // -----------------------------
        // PURCHASE RETURN ITEMS TABLE
        // -----------------------------
        Schema::create('purchase_return_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('purchase_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_item_id')->nullable()->constrained()->nullOnDelete(); // link to original item
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->decimal('quantity', 15, 2)->default(0);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['purchase_return_id', 'product_id']);
        });

        // -----------------------------
        // PURCHASE RETURN PAYMENTS TABLE
        // -----------------------------
        Schema::create('purchase_return_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('purchase_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_method_id')->nullable()->constrained()->nullOnDelete();

            $table->decimal('amount', 15, 2)->default(0);
            $table->dateTime('payment_date');
            $table->string('reference')->nullable();
            $table->string('reason')->nullable();
            $table->text('note')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['payment_method_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_return_payments');
        Schema::dropIfExists('purchase_return_items');
        Schema::dropIfExists('purchase_returns');
    }
};
