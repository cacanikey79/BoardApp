<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksTable extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('board_id');  // harus unsignedBigInteger!
    $table->string('title');
    $table->text('description')->nullable();
    $table->boolean('completed')->default(false);
    $table->enum('status', ['todo', 'inprogress', 'done'])->default('todo');
    $table->timestamps();

    $table->foreign('board_id')
          ->references('id')
          ->on('boards')
          ->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
}
