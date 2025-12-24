<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salary_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('designation_id')->constrained()->onDelete('cascade');
            
            // Basic salary
            $table->decimal('basic_salary', 10, 2);
            
            // Allowances
            $table->decimal('hra', 10, 2)->default(0);
            $table->decimal('transport_allowance', 10, 2)->default(0);
            $table->decimal('medical_allowance', 10, 2)->default(0);
            $table->decimal('special_allowance', 10, 2)->default(0);
            
            // Deductions
            $table->decimal('provident_fund', 10, 2)->default(0);
            $table->decimal('professional_tax', 10, 2)->default(0);
            $table->decimal('income_tax', 10, 2)->default(0);
            $table->decimal('other_deductions', 10, 2)->default(0);
            
            // Calculated fields
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('net_salary', 10, 2);
            
            // Status and timing
            $table->date('effective_from');
            $table->enum('status', ['active', 'inactive'])->default('active');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['employee_id', 'status']);
            $table->index(['effective_from']);
            $table->index(['designation_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('salary_structures');
    }
};