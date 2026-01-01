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
        if (!Schema::hasTable('payslips')) {
            Schema::create('payslips', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
                $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
                $table->string('month', 7);
                $table->integer('total_days');
                $table->integer('holidays')->default(0);
                $table->integer('working_days')->default(0);
                $table->integer('leave_days')->default(0);
                $table->decimal('leave_hours', 5, 2)->default(0);
                $table->double('monthly_salary')->default(0);
                $table->double('per_day_salary')->default(0);
                $table->double('per_hour_salary')->default(0);
                $table->double('deduction_amount')->default(0);
                $table->double('net_salary')->default(0);
                $table->string('status')->default('Generated');
                $table->timestamp('paid_at')->nullable(); 
                $table->integer('created_by')->nullable();
                $table->timestamps();
                // Prevent duplicate payslip for same employee + month
                $table->unique(['employee_id', 'month']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};
