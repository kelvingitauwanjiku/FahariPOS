<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();

            // Supplier & Warehouse
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade'); // Supplier
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade'); // Warehouse

            // Purchase details
            $table->string('invoice_no')->unique()->nullable(); // Unique invoice number
            $table->date('purchase_date')->default(now());
            $table->enum('status', ['pending','partial','completed','cancelled','received','paid','processing','on_hold','returned','approved','rejected'
            ])->default('pending');

            $table->decimal('total_amount', 15, 2)->default(0); // Total value of purchase
            $table->decimal('paid_amount', 15, 2)->default(0); // Amount already paid
            $table->decimal('due_amount', 15, 2)->default(0); // Amount due
            $table->string('payment_method')->nullable(); // Cash, Bank, Mpesa, Credit, etc.

            // Extra fields
            $table->text('notes')->nullable(); // Optional notes
            $table->string('reference_no')->nullable(); // Optional external reference
            $table->string('attachment')->nullable(); // PDF invoice, image, etc.

            // User tracking
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            // Tax & Discounts
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);

            // Soft delete for safety
            $table->softDeletes();

            $table->timestamps();
        });

        // Optional: Pivot table for purchase items
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->decimal('quantity', 15, 2)->default(0);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
    }
};
