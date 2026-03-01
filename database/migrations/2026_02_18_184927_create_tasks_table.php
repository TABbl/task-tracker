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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('board_column_id')->nullable();
            $table->foreign('board_column_id')->references('id')->on('board_columns')
                ->onDelete('set null');
            $table->unsignedBigInteger('task_priority_id')->nullable();
            $table->foreign('task_priority_id')->references('id')->on('task_priorities')
                ->onDelete('set null');
            $table->string('title', 255);
            $table->string('description')->nullable();
            $table->boolean('is_archived')->default(false);
            $table->integer('order')->default(1);
            $table->dateTime('deadline_at', 0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
