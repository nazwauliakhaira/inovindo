<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_magangs', function (Blueprint $table) {
            if (!Schema::hasColumn('peserta_magangs', 'surat_pengantar')) {
                $table->string('surat_pengantar')->nullable();
            }
            if (!Schema::hasColumn('peserta_magangs', 'transkrip_nilai')) {
                $table->string('transkrip_nilai')->nullable();
            }
            if (!Schema::hasColumn('peserta_magangs', 'berkas_pendukung')) {
                $table->string('berkas_pendukung')->nullable();
            }
            if (!Schema::hasColumn('peserta_magangs', 'divisi_pilihan')) {
                $table->string('divisi_pilihan')->nullable();
            }
            if (!Schema::hasColumn('peserta_magangs', 'status_pengajuan')) {
                $table->string('status_pengajuan')->default('Diproses');
            }
            if (!Schema::hasColumn('peserta_magangs', 'wawancara_at')) {
                $table->dateTime('wawancara_at')->nullable();
            }
            if (!Schema::hasColumn('peserta_magangs', 'catatan_hrd')) {
                $table->text('catatan_hrd')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('peserta_magangs', function (Blueprint $table) {
            $cols = ['surat_pengantar', 'transkrip_nilai', 'berkas_pendukung', 'divisi_pilihan', 'status_pengajuan', 'wawancara_at', 'catatan_hrd'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('peserta_magangs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
