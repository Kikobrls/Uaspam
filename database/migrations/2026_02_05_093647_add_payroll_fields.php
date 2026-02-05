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
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('basic_salary', 15, 2)->default(0);
        });

        Schema::table('salaries', function (Blueprint $table) {
            $table->decimal('basic_salary', 15, 2)->after('employee_id');
            $table->decimal('allowances', 15, 2)->default(0)->after('basic_salary');
            $table->decimal('deductions', 15, 2)->default(0)->after('allowances');
            // SQLite might have issues with renaming and modifying type simultaneously or reordering.
            // But we will try standard Laravel way.
            $table->renameColumn('amount', 'total');
            $table->string('status')->default('pending')->after('payment_date');
        });

        // Separate schema call for modification if needed, but renameColumn is schema builder operation.
        // Changing type of 'total' (was 'amount') to 15,2 if it was different.
        // Previous migration said decimal('amount', 10, 2).
        Schema::table('salaries', function (Blueprint $table) {
             $table->decimal('total', 15, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('basic_salary');
        });

        Schema::table('salaries', function (Blueprint $table) {
            $table->dropColumn(['basic_salary', 'allowances', 'deductions', 'status']);
            $table->renameColumn('total', 'amount');
        });

         Schema::table('salaries', function (Blueprint $table) {
             $table->decimal('amount', 10, 2)->change();
        });
    }
};
