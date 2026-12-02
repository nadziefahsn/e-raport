<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilai_hafalans', function (Blueprint $table) {
            $table->string('jilid')->nullable()->after('materi_id');
            $table->string('halaman')->nullable()->after('jilid');
        });
    }

    public function down(): void
    {
        Schema::table('nilai_hafalans', function (Blueprint $table) {
            $table->dropColumn(['jilid', 'halaman']);
        });
    }
};