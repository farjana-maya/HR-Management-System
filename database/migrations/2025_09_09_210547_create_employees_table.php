<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 100)->unique()->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('emergency_phone', 20)->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('join_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('photo', 250)->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->string('certificate', 250)->nullable();
            $table->string('experience_letter', 250)->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('national_id', 50)->nullable();
            $table->string('password', 255)->nullable(); // Added password column

            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained('departments')
                  ->nullOnDelete();

            $table->foreignId('designation_id')
                  ->nullable()
                  ->constrained('designations')
                  ->nullOnDelete();

            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for better performance
            $table->index('status');
            $table->index('department_id');
            $table->index('designation_id');
            $table->index(['status', 'department_id']);
            $table->index('gender');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};