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
        Schema::create('task_files', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('task_id');
    $table->string('file_path', 255);
    $table->timestamp('uploaded_at')->useCurrent();
    $table->timestamps();
    
    $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('task_files');
    }
};
