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
            $table->dropColumn(['amount', 'type']);
            $table->decimal('basic_salary', 15, 2);
            $table->decimal('allowances', 15, 2)->default(0);
            $table->decimal('deductions', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->string('status')->default('pending');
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
            $table->dropColumn(['basic_salary', 'allowances', 'deductions', 'total', 'status']);
            $table->decimal('amount', 10, 2);
            $table->string('type')->default('monthly');
        });
    }
};
