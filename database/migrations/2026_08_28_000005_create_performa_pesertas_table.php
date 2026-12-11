<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performa_pesertas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peserta_magang_id')
                ->constrained('peserta_magangs')
                ->cascadeOnDelete();

            $table->integer('nilai')->default(0);
            $table->string('kategori')->nullable();
            $table->text('catatan')->nullable();
            $table->date('tanggal');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performa_pesertas');
    }
};