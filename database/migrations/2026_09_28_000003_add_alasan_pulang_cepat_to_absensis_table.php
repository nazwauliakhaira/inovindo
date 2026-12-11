<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            if (!Schema::hasColumn('absensis', 'alasan_pulang_cepat')) {
                $table->text('alasan_pulang_cepat')->nullable()->after('keterangan');
            }
            if (!Schema::hasColumn('absensis', 'is_pulang_cepat')) {
                $table->boolean('is_pulang_cepat')->default(false)->after('alasan_pulang_cepat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn(['alasan_pulang_cepat', 'is_pulang_cepat']);
        });
    }
};
