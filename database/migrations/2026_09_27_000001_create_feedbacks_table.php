<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('peserta_magang_id')->nullable()->constrained('peserta_magangs')->onDelete('set null');
            $table->string('kategori')->default('Program Magang');
            $table->string('subjek')->nullable();
            $table->text('pesan');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->boolean('is_anonim')->default(false);
            $table->enum('status', ['terkirim', 'dibaca', 'ditindaklanjuti'])->default('terkirim');
            $table->text('balasan_admin')->nullable();
            $table->timestamp('dibalas_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
