<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            if (!Schema::hasColumn('absensis', 'ruangan_id')) {
                $table->foreignId('ruangan_id')->nullable()->after('peserta_magang_id')
                    ->constrained('ruangans')->nullOnDelete();
            }
            if (!Schema::hasColumn('absensis', 'latitude')) {
                $table->double('latitude')->nullable()->after('lokasi');
            }
            if (!Schema::hasColumn('absensis', 'longitude')) {
                $table->double('longitude')->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('absensis', 'jarak_meter')) {
                $table->float('jarak_meter')->nullable()->after('longitude');
            }
        });

        Schema::table('performa_pesertas', function (Blueprint $table) {
            foreach ([
                'periode' => fn ($t) => $t->string('periode')->nullable(),
                'total_hari' => fn ($t) => $t->integer('total_hari')->default(0),
                'total_hadir' => fn ($t) => $t->integer('total_hadir')->default(0),
                'total_telat' => fn ($t) => $t->integer('total_telat')->default(0),
                'total_alpha' => fn ($t) => $t->integer('total_alpha')->default(0),
                'skor_kehadiran' => fn ($t) => $t->float('skor_kehadiran')->default(0),
                'skor_tugas' => fn ($t) => $t->float('skor_tugas')->default(0),
                'skor_evaluasi' => fn ($t) => $t->float('skor_evaluasi')->default(0),
                'skor_ketepatan' => fn ($t) => $t->float('skor_ketepatan')->default(0),
                'skor_total' => fn ($t) => $t->float('skor_total')->default(0),
                'ranking' => fn ($t) => $t->integer('ranking')->nullable(),
            ] as $col => $definer) {
                if (!Schema::hasColumn('performa_pesertas', $col)) {
                    $definer($table);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ruangan_id');
            $table->dropColumn(['latitude', 'longitude', 'jarak_meter']);
        });

        Schema::table('performa_pesertas', function (Blueprint $table) {
            $table->dropColumn([
                'periode', 'total_hari', 'total_hadir', 'total_telat', 'total_alpha',
                'skor_kehadiran', 'skor_tugas', 'skor_evaluasi', 'skor_ketepatan',
                'skor_total', 'ranking',
            ]);
        });
    }
};
