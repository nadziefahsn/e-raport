<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matas', function (Blueprint $table) {
            $table->dropColumn([
                'ketajaman_kanan', 
                'ketajaman_kiri', 
                'buta_warna', 
                'radang_kanan', 
                'radang_kiri', 
                'juling_kanan', 
                'juling_kiri'
            ]);

            $table->string('kesehatan_mata')->nullable()->after('anggota_kelas_id');
        });
    }

    public function down(): void
    {
        Schema::table('matas', function (Blueprint $table) {
            $table->dropColumn('kesehatan_mata');
        });
    }
};