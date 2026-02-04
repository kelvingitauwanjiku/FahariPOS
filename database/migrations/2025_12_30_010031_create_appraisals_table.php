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
        Schema::create('appraisals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->foreignId('reviewer_id')->constrained('users'); // The Manager
            $table->date('review_date');
            $table->string('period'); // e.g., "Q1 2024" or "Annual"

            // Competency Scores (1-10)
            $table->integer('technical_skill')->default(0);
            $table->integer('communication')->default(0);
            $table->integer('teamwork')->default(0);
            $table->integer('reliability')->default(0);

            $table->text('achievements')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->decimal('final_score', 5, 2); // Calculated average
            $table->string('rating_label');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appraisals');
    }
};
