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
        Schema::table('sertifikats', function (Blueprint $table) {
            $table->string('divisi')->nullable()->after('nomor_sertifikat');
            $table->string('predikat')->nullable()->default('SANGAT BAIK (EXCELLENT)')->after('divisi');
            $table->text('keterangan')->nullable()->after('predikat');
            $table->string('file_pdf')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sertifikats', function (Blueprint $table) {
            $table->dropColumn(['divisi', 'predikat', 'keterangan']);
        });
    }
};
