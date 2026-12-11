<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi_briefings', function (Blueprint $table) {
            if (!Schema::hasColumn('absensi_briefings', 'rencana_kerja')) {
                $table->text('rencana_kerja')->nullable()->after('catatan');
            }
            if (!Schema::hasColumn('absensi_briefings', 'kendala')) {
                $table->text('kendala')->nullable()->after('rencana_kerja');
            }
            if (!Schema::hasColumn('absensi_briefings', 'catatan_mentor')) {
                $table->text('catatan_mentor')->nullable()->after('kendala');
            }
            if (!Schema::hasColumn('absensi_briefings', 'nilai_review')) {
                $table->integer('nilai_review')->nullable()->after('catatan_mentor');
            }
        });

        if (!Schema::hasTable('jadwal_ruangans')) {
            Schema::create('jadwal_ruangans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ruangan_id')->constrained('ruangans')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('judul_kegiatan');
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('penanggung_jawab')->nullable();
                $table->text('keterangan')->nullable();
                $table->string('status')->default('disetujui');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::table('absensi_briefings', function (Blueprint $table) {
            $cols = ['rencana_kerja', 'kendala', 'catatan_mentor', 'nilai_review'];
            $toDrop = [];
            foreach ($cols as $c) {
                if (Schema::hasColumn('absensi_briefings', $c)) {
                    $toDrop[] = $c;
                }
            }
            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });

        Schema::dropIfExists('jadwal_ruangans');
    }
};
