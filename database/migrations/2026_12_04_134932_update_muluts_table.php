<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('muluts', function (Blueprint $table) {
            $table->string('kesehatan_mulut')->nullable()->change();
            
            $table->dropColumn('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('muluts', function (Blueprint $table) {
            $table->string('kesehatan_mulut')->nullable()->change();
            $table->string('keterangan')->nullable();
        });
    }
};