<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_magangs', function (Blueprint $table) {
            $columns = [
                'nama' => fn ($t) => $t->string('nama')->nullable(),
                'email' => fn ($t) => $t->string('email')->nullable(),
                'institusi' => fn ($t) => $t->string('institusi')->nullable(),
                'program' => fn ($t) => $t->string('program')->nullable(),
                'foto' => fn ($t) => $t->string('foto')->nullable(),
                'no_hp' => fn ($t) => $t->string('no_hp')->nullable(),
                'jenis_kelamin' => fn ($t) => $t->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable(),
                'tempat_lahir' => fn ($t) => $t->string('tempat_lahir')->nullable(),
                'tanggal_lahir' => fn ($t) => $t->date('tanggal_lahir')->nullable(),
                'agama' => fn ($t) => $t->string('agama')->nullable(),
                'alamat' => fn ($t) => $t->text('alamat')->nullable(),
                'alamat_rumah' => fn ($t) => $t->text('alamat_rumah')->nullable(),
                'alamat_kos' => fn ($t) => $t->text('alamat_kos')->nullable(),
                'provinsi' => fn ($t) => $t->string('provinsi')->nullable(),
                'kota' => fn ($t) => $t->string('kota')->nullable(),
                'kota_kabupaten' => fn ($t) => $t->string('kota_kabupaten')->nullable(),
                'kecamatan' => fn ($t) => $t->string('kecamatan')->nullable(),
                'kode_pos' => fn ($t) => $t->string('kode_pos')->nullable(),
                'profesi' => fn ($t) => $t->string('profesi')->nullable(),
                'tentang_saya' => fn ($t) => $t->text('tentang_saya')->nullable(),
                'link_cv' => fn ($t) => $t->string('link_cv')->nullable(),
                'portfolio' => fn ($t) => $t->string('portfolio')->nullable(),
                'facebook' => fn ($t) => $t->string('facebook')->nullable(),
                'instagram' => fn ($t) => $t->string('instagram')->nullable(),
                'linkedin' => fn ($t) => $t->string('linkedin')->nullable(),
                'nisn_nim_nip' => fn ($t) => $t->string('nisn_nim_nip')->nullable(),
                'tahun_masuk' => fn ($t) => $t->string('tahun_masuk')->nullable(),
                'periode_mulai' => fn ($t) => $t->date('periode_mulai')->nullable(),
                'periode_selesai' => fn ($t) => $t->date('periode_selesai')->nullable(),
            ];

            foreach ($columns as $name => $definition) {
                if (!Schema::hasColumn('peserta_magangs', $name)) {
                    $definition($table);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('peserta_magangs', function (Blueprint $table) {
            $dropCols = [
                'nama', 'email', 'institusi', 'program', 'foto', 'jenis_kelamin',
                'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'alamat_rumah',
                'alamat_kos', 'provinsi', 'kota', 'kota_kabupaten', 'kecamatan',
                'kode_pos', 'profesi', 'tentang_saya', 'link_cv', 'portfolio',
                'facebook', 'instagram', 'linkedin', 'nisn_nim_nip', 'tahun_masuk',
                'periode_mulai', 'periode_selesai'
            ];

            $toDrop = [];
            foreach ($dropCols as $col) {
                if (Schema::hasColumn('peserta_magangs', $col)) {
                    $toDrop[] = $col;
                }
            }

            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });
    }
};
