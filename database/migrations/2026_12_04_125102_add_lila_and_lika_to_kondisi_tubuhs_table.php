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
        Schema::table('kondisi_tubuhs', function (Blueprint $table) {
            $table->string('lila')->nullable()->after('tinggi_badan');
            $table->string('lika')->nullable()->after('lila');
        });
    }

    public function down(): void
    {
        Schema::table('kondisi_tubuhs', function (Blueprint $table) {
            $table->dropColumn(['lila', 'lika']);
        });
    }
};
