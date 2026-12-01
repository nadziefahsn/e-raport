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
        Schema::create('narasi_raports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_kelas_id')->unique()->constrained('anggota_kelas')->cascadeOnDelete();
            $table->text('nilai_agama')->nullable();
            $table->text('jati_diri')->nullable();
            $table->text('literasi_steam')->nullable();
            $table->text('sikap_mulia')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('narasi_raports');
    }
};
