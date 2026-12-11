<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Inovindo Academy Buka Batch Magang Baru 2026',
                'ringkasan' => 'Pendaftaran program magang batch terbaru resmi dibuka untuk mahasiswa dari berbagai jurusan di seluruh Indonesia.',
                'konten' => 'Inovindo Academy dengan bangga mengumumkan pembukaan pendaftaran program magang batch terbaru untuk tahun 2026. Program ini terbuka untuk mahasiswa tingkat akhir dari berbagai jurusan seperti Teknik Informatika, Sistem Informasi, Manajemen, dan Desain Komunikasi Visual. Peserta akan mendapatkan bimbingan langsung dari mentor berpengalaman, proyek nyata, serta sertifikat resmi di akhir program. Pendaftaran dapat dilakukan melalui portal resmi Inovindo Academy.',
                'kategori' => 'Pengumuman',
                'penulis' => 'Tim HRD Inovindo',
                'tanggal_terbit' => now()->subDays(2),
            ],
            [
                'judul' => 'Peserta Terbaik Bulan Ini Raih Apresiasi dari Manajemen',
                'ringkasan' => 'Penilaian performa bulanan menghasilkan tiga peserta magang terbaik yang mendapatkan penghargaan khusus.',
                'konten' => 'Sebagai bentuk apresiasi terhadap kinerja dan dedikasi peserta magang, manajemen Inovindo Academy memberikan penghargaan kepada tiga peserta dengan performa terbaik bulan ini. Penilaian dilakukan berdasarkan kehadiran, kualitas tugas, serta kontribusi dalam briefing mingguan. Program apresiasi ini diharapkan dapat memotivasi seluruh peserta untuk terus meningkatkan kualitas kerja selama masa magang.',
                'kategori' => 'Prestasi',
                'penulis' => 'Divisi Pengembangan SDM',
                'tanggal_terbit' => now()->subDays(6),
            ],
            [
                'judul' => 'Workshop Pengembangan Web Modern untuk Peserta Magang',
                'ringkasan' => 'Inovindo Academy menggelar workshop teknis mengenai pengembangan aplikasi web modern menggunakan Laravel.',
                'konten' => 'Dalam rangka meningkatkan kompetensi teknis peserta magang, Inovindo Academy menyelenggarakan workshop pengembangan aplikasi web modern dengan fokus pada framework Laravel dan praktik terbaik pengembangan perangkat lunak. Workshop ini diikuti oleh seluruh peserta magang divisi teknologi dan menghadirkan narasumber dari tim engineering internal. Materi mencakup arsitektur MVC, manajemen basis data, hingga praktik keamanan aplikasi.',
                'kategori' => 'Kegiatan',
                'penulis' => 'Tim Engineering',
                'tanggal_terbit' => now()->subDays(10),
            ],
        ];

        foreach ($items as $item) {
            Berita::updateOrCreate(
                ['slug' => Str::slug($item['judul'])],
                [
                    'judul' => $item['judul'],
                    'ringkasan' => $item['ringkasan'],
                    'konten' => $item['konten'],
                    'kategori' => $item['kategori'],
                    'penulis' => $item['penulis'],
                    'is_published' => true,
                    'tanggal_terbit' => $item['tanggal_terbit'],
                ]
            );
        }
    }
}
