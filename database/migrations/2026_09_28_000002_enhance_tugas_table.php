<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            if (!Schema::hasColumn('tugas', 'tipe_pengajuan')) {
                $table->string('tipe_pengajuan')->default('instruksi_mentor')->after('user_id');
            }
            if (!Schema::hasColumn('tugas', 'berkas_hasil')) {
                $table->string('berkas_hasil')->nullable()->after('link_hasil');
            }
            if (!Schema::hasColumn('tugas', 'catatan_revisi')) {
                $table->text('catatan_revisi')->nullable()->after('catatan_mentor');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn(['tipe_pengajuan', 'berkas_hasil', 'catatan_revisi']);
        });
    }
};
