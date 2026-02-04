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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();

            // Staff reference
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');

            // Leave type (annual, sick, casual, unpaid, etc.)
            $table->string('type');

            // Leave period
            $table->date('start_date');
            $table->date('end_date');

            // Total days automatically calculated
            $table->integer('total_days')->nullable();

            // Status: pending, approved, rejected
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Optional reason or notes
            $table->text('reason')->nullable();

            // Admin or manager who approved/rejected
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');

            // Optional comments
            $table->text('comments')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
