<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();

            // Core info
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('staff_code')->unique();
            $table->string('designation')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('supervisor_id')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->enum('status', ['active','inactive','suspended','terminated'])->default('active');

            // Contact info
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('emergency_contact_relationship')->nullable();

            // Personal info
            $table->date('dob')->nullable();
            $table->enum('gender', ['male','female','other'])->nullable();
            $table->enum('marital_status', ['single','married','divorced','widowed'])->nullable();
            $table->string('blood_group')->nullable();
            $table->string('national_id')->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('linkedin_profile')->nullable();
            $table->string('personal_website')->nullable();

            // Employment info
            $table->date('hire_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('salary', 15, 2)->nullable();
            $table->string('work_email')->nullable();
            $table->string('work_phone')->nullable();
            $table->enum('employee_type', ['full-time','part-time','contractor','intern'])->default('full-time');
            $table->text('skills')->nullable(); // JSON array
            $table->text('notes')->nullable();

            // Business card info
            $table->string('card_design_template')->nullable();
            $table->string('card_color')->nullable();
            $table->string('card_font')->nullable();
            $table->string('qr_code')->nullable();
            $table->timestamp('business_card_generated_at')->nullable();

            // Tracking
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->string('login_ip')->nullable();

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            // Timestamps & soft deletes
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('supervisor_id')->references('id')->on('staff')->onDelete('set null');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
