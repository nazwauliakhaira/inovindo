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
        Schema::table('absensi_briefings', function (Blueprint $table) {
            if (!Schema::hasColumn('absensi_briefings', 'sync_tugas')) {
                $table->boolean('sync_tugas')->default(false)->after('rencana_kerja');
            }
            if (!Schema::hasColumn('absensi_briefings', 'checklist_tasks')) {
                $table->text('checklist_tasks')->nullable()->after('sync_tugas');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensi_briefings', function (Blueprint $table) {
            $table->dropColumn(['sync_tugas', 'checklist_tasks']);
        });
    }
};
