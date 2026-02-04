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
        Schema::create('brands', function (Blueprint $table) {
            $table->id();

            // Basic brand info
            $table->string('name')->unique();
            $table->string('slug')->unique();

            // Optional fields
            $table->string('logo')->nullable(); // brand logo image
            $table->text('description')->nullable();

            // Status fields
            $table->boolean('is_active')->default(true);

            // KPI fields (for Dashboard analytics)
            $table->unsignedInteger('total_products')->default(0);
            $table->unsignedInteger('total_stock')->default(0);
            $table->unsignedInteger('total_sales')->default(0);

            // Audit fields
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
