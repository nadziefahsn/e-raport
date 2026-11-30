<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sikap_mulias', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('sikap_id');
            $table->text('indikator_sikap');
            $table->string('jenjang');
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajarans')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sikap_mulias');
    }
};