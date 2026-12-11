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
        Schema::table('tugas', function (Blueprint $table) {
            if (!Schema::hasColumn('tugas', 'deadline')) {
                $table->dateTime('deadline')->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('tugas', 'dikumpulkan_at')) {
                $table->dateTime('dikumpulkan_at')->nullable()->after('berkas_hasil');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn(['deadline', 'dikumpulkan_at']);
        });
    }
};
