<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('board_columns', function (Blueprint $table) {
            $table->double('order')->default(0)->change();
        });
        Schema::table('tasks', function (Blueprint $table) {
            $table->double('order')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('board_columns', function (Blueprint $table) {
            $table->integer('order')->default(1)->change();
        });
        Schema::table('tasks', function (Blueprint $table) {
            $table->integer('order')->default(1)->change();
        });
    }
};
