<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_counts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained()->cascadeOnDelete();

            $table->integer('system_stock')->default(0); // stock calculated by system
            $table->integer('physical_stock')->default(0); // stock counted physically
            $table->integer('difference')->virtualAs('physical_stock - system_stock'); // difference

            $table->text('notes')->nullable(); // any observation

            $table->foreignId('counted_by')->constrained('users')->cascadeOnDelete(); // user who counted
            $table->dateTime('counted_at')->default(now());

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_counts');
    }
};

