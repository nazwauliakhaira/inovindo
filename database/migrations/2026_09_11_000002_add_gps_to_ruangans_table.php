<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ruangans', function (Blueprint $table) {
            if (!Schema::hasColumn('ruangans', 'latitude')) {
                $table->double('latitude')->nullable()->after('lokasi');
            }
            if (!Schema::hasColumn('ruangans', 'longitude')) {
                $table->double('longitude')->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('ruangans', 'radius_meter')) {
                $table->integer('radius_meter')->default(100)->after('longitude');
            }
            if (!Schema::hasColumn('ruangans', 'kapasitas')) {
                $table->integer('kapasitas')->default(20)->after('radius_meter');
            }
            if (!Schema::hasColumn('ruangans', 'fasilitas')) {
                $table->text('fasilitas')->nullable()->after('kapasitas');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ruangans', function (Blueprint $table) {
            $cols = ['latitude', 'longitude', 'radius_meter', 'kapasitas', 'fasilitas'];
            $toDrop = [];
            foreach ($cols as $c) {
                if (Schema::hasColumn('ruangans', $c)) {
                    $toDrop[] = $c;
                }
            }
            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });
    }
};
