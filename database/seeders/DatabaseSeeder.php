<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PesertaMagang;
use App\Models\Ruangan;
use App\Models\PerformaPeserta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@inovindo.com'],
            [
                'name' => 'Admin Inovindo',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'peserta@inovindo.test'],
            [
                'name' => 'Peserta Demo',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );

        $peserta = PesertaMagang::create([
            'user_id' => $user->id,
            'nama' => 'Peserta Demo',
            'email' => 'peserta@inovindo.test',
            'institusi' => 'Universitas Demo',
            'program' => 'Web Development',
            'periode_mulai' => now()->startOfMonth(),
            'periode_selesai' => now()->addMonths(3),
            'status' => 'aktif',
        ]);

        Ruangan::create([
            'nama' => 'Ruang Academy',
            'alamat' => 'PT Inovindo Media dan Digital',
            'latitude' => -0.9471,
            'longitude' => 100.4172,
            'radius' => 150,
            'kapasitas' => 30,
            'fasilitas' => 'AC, WiFi, Proyektor',
        ]);

        PerformaPeserta::create([
            'peserta_magang_id' => $peserta->id,
            'periode' => now()->format('Y-m'),
            'total_hari' => 20,
            'total_hadir' => 19,
            'total_telat' => 1,
            'total_alpha' => 0,
            'skor_kehadiran' => 95,
            'skor_tugas' => 90,
            'skor_evaluasi' => 92,
            'skor_ketepatan' => 95,
            'skor_total' => 93.4,
            'ranking' => 1,
        ]);

        $this->call(BeritaSeeder::class);
    }
}