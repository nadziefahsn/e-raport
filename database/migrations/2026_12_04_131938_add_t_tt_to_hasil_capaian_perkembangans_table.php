<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_capaian_perkembangans', function (Blueprint $table) {
            $table->enum('nilai', ['BB', 'MB', 'BSH', 'BSB', 'T', 'TT'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('hasil_capaian_perkembangans', function (Blueprint $table) {
            $table->enum('nilai', ['BB', 'MB', 'BSH', 'BSB'])->nullable()->change();
        });
    }
};