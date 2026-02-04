<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->decimal('credit_limit', 12, 2)->default(0)->after('notes');
            $table->decimal('current_balance', 12, 2)->default(0)->after('credit_limit');
            $table->decimal('credit_remaining', 12, 2)->default(0)->after('current_balance');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['credit_limit', 'current_balance', 'credit_remaining']);
        });
    }
};

