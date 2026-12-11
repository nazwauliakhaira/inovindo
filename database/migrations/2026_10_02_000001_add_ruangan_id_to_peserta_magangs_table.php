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
        if (!Schema::hasColumn('peserta_magangs', 'ruangan_id')) {
            Schema::table('peserta_magangs', function (Blueprint $table) {
                $table->foreignId('ruangan_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('ruangans')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('peserta_magangs', 'ruangan_id')) {
            Schema::table('peserta_magangs', function (Blueprint $table) {
                $table->dropConstrainedForeignId('ruangan_id');
            });
        }
    }
};
