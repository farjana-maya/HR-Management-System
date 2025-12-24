<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('login_rules', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('employee_id')->unique();
    $table->time('login_time');
    $table->integer('grace_period_minutes')->default(15);
    $table->decimal('fine_per_day', 10, 2)->nullable();
    $table->timestamps();
    
    $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('login_rules');
    }
};
