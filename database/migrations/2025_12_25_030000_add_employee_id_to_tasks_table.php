<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_id')->nullable()->after('group_id');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending')->after('assigned_at');
            $table->integer('progress')->default(0)->after('status');
            $table->text('description')->nullable()->after('note');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium')->after('description');
            
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropColumn(['employee_id', 'status', 'progress', 'description', 'priority']);
        });
    }
};