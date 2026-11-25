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
        Schema::table('kesehatan_gigis', function (Blueprint $table) {
            $table->enum('kesehatan_gigi', ['Baik', 'Kurang baik'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('kesehatan_gigis', function (Blueprint $table) {
            $table->enum('kesehatan_gigi', ['Baik', 'Kurang baik'])->nullable(false)->change();
        });
    }
};
