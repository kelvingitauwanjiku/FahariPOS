<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // --------------------------------------------------
            // Core Identification
            // --------------------------------------------------
            $table->uuid('uuid')->unique()->index();
            $table->string('name', 255)->index();
            $table->string('sku', 100)->unique()->index();
            $table->string('slug')->unique()->index();
            $table->string('barcode')->nullable()->unique()->index();
            $table->text('description')->nullable();

            // --------------------------------------------------
            // Relationships
            // --------------------------------------------------
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tax_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('currency_id')->nullable()->constrained()->nullOnDelete();

            // --------------------------------------------------
            // Financials
            // --------------------------------------------------
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->decimal('selling_price', 15, 2)->default(0);
            $table->decimal('wholesale_price', 15, 2)->default(0);
            $table->decimal('discount_price', 15, 2)->nullable();

            // --------------------------------------------------
            // Inventory Management
            // --------------------------------------------------
            $table->integer('stock')->default(0);
            $table->integer('alert_quantity')->default(5);
            $table->integer('min_stock')->default(0);
            $table->integer('max_stock')->default(100);

            $table->enum('stock_status', [
                'in_stock',
                'out_of_stock',
                'on_backorder',
                'discontinued'
            ])->default('in_stock')->index();

            // --------------------------------------------------
            // Batch, Expiry & Traceability
            // --------------------------------------------------
            $table->string('batch_number')->nullable()->index();
            $table->string('lot_number')->nullable()->index();
            $table->date('manufactured_date')->nullable();
            $table->integer('shelf_life_days')->nullable();
            $table->date('expiry_date')->nullable()->index();

            // --------------------------------------------------
            // Metadata & Flags
            // --------------------------------------------------
            $table->json('attributes')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();

            // --------------------------------------------------
            // Audit Trail
            // --------------------------------------------------
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // --------------------------------------------------
            // Performance Indexes
            // --------------------------------------------------
            $table->index(['category_id', 'stock_status']);
            $table->index(['warehouse_id', 'stock_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
