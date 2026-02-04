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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // Company Information
            $table->string('company_name')->default('My Company');
            $table->string('company_address')->nullable();
            $table->string('company_city')->nullable();
            $table->string('company_country')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_logo')->nullable(); // path to logo

            // Invoice Settings
            $table->string('invoice_prefix')->default('INV');
            $table->integer('invoice_start_number')->default(1);
            $table->string('invoice_date_format')->default('d M Y');
            $table->text('invoice_footer')->nullable();
            $table->boolean('invoice_include_logo')->default(true);

            // Receipt Settings (for thermal printers)
            $table->string('receipt_prefix')->default('REC');
            $table->integer('receipt_start_number')->default(1);
            $table->string('receipt_date_format')->default('d M Y - H:i');
            $table->text('receipt_footer')->nullable();
            $table->boolean('receipt_include_logo')->default(true);
            $table->integer('receipt_width_mm')->default(80);

            // Invoice/Receipt display options
            $table->boolean('show_supplier_email')->default(true);
            $table->boolean('show_supplier_phone')->default(true);
            $table->boolean('show_warehouse_info')->default(true);
            $table->boolean('show_qr_code')->default(true);

            // Currency & Labels
            $table->string('currency_symbol')->default('KES');
            $table->string('tax_label')->default('Tax');
            $table->string('discount_label')->default('Discount');

            // Optional: Notes & QR settings
            $table->boolean('show_notes')->default(true);
            $table->integer('qr_code_size')->default(100); // px

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
