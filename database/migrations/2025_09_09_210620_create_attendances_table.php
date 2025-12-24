<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->date('date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('work_hours')->nullable(); // e.g., "8h 30m"
            $table->string('overtime_hours')->nullable(); // e.g., "1h 15m"
            $table->enum('status', ['present', 'absent', 'late', 'half_day', 'leave'])->default('absent');
            $table->boolean('is_late')->default(false);
            $table->boolean('is_weekend')->default(false);
            $table->boolean('is_holiday')->default(false);
            $table->decimal('late_fine', 8, 2)->default(0);
            $table->text('check_in_note')->nullable(); // Optional note during check-in
            $table->text('check_out_note')->nullable(); // Optional note during check-out
            $table->string('check_in_location')->nullable(); // GPS location or IP
            $table->string('check_out_location')->nullable(); // GPS location or IP
            $table->timestamps();

            // Indexes for better performance
            $table->index(['employee_id', 'date']);
            $table->index('date');
            $table->index('status');

            // Foreign key constraint
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            
            // Unique constraint to prevent duplicate entries for same employee on same date
            $table->unique(['employee_id', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};