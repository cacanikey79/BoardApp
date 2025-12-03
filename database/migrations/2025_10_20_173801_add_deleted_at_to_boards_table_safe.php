<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boards', function (Blueprint $table) {
            if (!Schema::hasColumn('boards', 'deleted_at')) {
                $table->softDeletes(); // menambahkan deleted_at nullable
            }
        });
    }

    public function down(): void
    {
        Schema::table('boards', function (Blueprint $table) {
            if (Schema::hasColumn('boards', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
