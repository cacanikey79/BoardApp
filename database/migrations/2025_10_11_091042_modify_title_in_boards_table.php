<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boards', function (Blueprint $table) {
            $table->string('title')->default('Board Baru')->change();
        });

        // Update baris existing yang null
        DB::table('boards')->whereNull('title')->update(['title' => 'Board Lama']);
    }

    public function down(): void
    {
        Schema::table('boards', function (Blueprint $table) {
            $table->string('title')->default(null)->change();
        });
    }
};
