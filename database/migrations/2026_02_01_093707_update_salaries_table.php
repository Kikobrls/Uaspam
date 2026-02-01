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
        Schema::table('salaries', function (Blueprint $table) {
            // SQLite restriction handling: standard Laravel migration usually handles this,
            // but for safety we add columns first, then drop if possible, or just ignore drop if it fails in dev.
            // But let's assume standard behavior.
            $table->dropColumn('amount');
            $table->decimal('basic_salary', 15, 2)->after('employee_id');
            $table->decimal('allowances', 15, 2)->default(0)->after('basic_salary');
            $table->decimal('deductions', 15, 2)->default(0)->after('allowances');
            $table->decimal('total', 15, 2)->after('deductions');
            $table->string('status')->default('pending')->after('payment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salaries', function (Blueprint $table) {
            $table->decimal('amount', 10, 2);
            $table->dropColumn(['basic_salary', 'allowances', 'deductions', 'total', 'status']);
        });
    }
};
