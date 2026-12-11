<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PesertaMagang;
use App\Models\Ruangan;
use App\Models\Absensi;
use App\Models\PerformaPeserta;
use App\Models\Briefing;
use App\Models\AbsensiBriefing;
use App\Models\JadwalRuangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class InovindoDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan akun Admin & Peserta Utama
        $admin = User::firstOrCreate(
            ['email' => 'admin@inovindo.com'],
            [
                'name' => 'Admin Inovindo',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $demoUser = User::firstOrCreate(
            ['email' => 'peserta@inovindo.test'],
            [
                'name' => 'Nazwa Aulia Khaira',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );

        // 2. Buat Ruangan Master
        $ruangan1 = Ruangan::updateOrCreate(
            ['nama_ruangan' => 'Ruangan Hijau Belakang (Gedung 1)'],
            [
                'lokasi' => 'PT Inovindo Media dan Digital - Gedung 1',
                'deskripsi' => 'Ruangan hijau belakang Gedung 1 Inovindo Academy.',
                'latitude' => -0.947100,
                'longitude' => 100.417200,
                'radius_meter' => 50,
                'kapasitas' => 25,
                'fasilitas' => 'AC, WiFi 100 Mbps, Proyektor HD, Workstation',
            ]
        );

        $ruangan2 = Ruangan::updateOrCreate(
            ['nama_ruangan' => 'Ruangan Tengah Putih (Gedung 1)'],
            [
                'lokasi' => 'PT Inovindo Media dan Digital - Gedung 1',
                'deskripsi' => 'Ruangan tengah putih Gedung 1 Inovindo Academy.',
                'latitude' => -0.947150,
                'longitude' => 100.417250,
                'radius_meter' => 50,
                'kapasitas' => 25,
                'fasilitas' => 'AC, WiFi 100 Mbps, Whiteboard, Fiber LAN',
            ]
        );

        $ruangan3 = Ruangan::updateOrCreate(
            ['nama_ruangan' => 'Ruangan Depan (Gedung 1)'],
            [
                'lokasi' => 'PT Inovindo Media dan Digital - Gedung 1',
                'deskripsi' => 'Ruangan depan Gedung 1 Inovindo Academy.',
                'latitude' => -0.947050,
                'longitude' => 100.417150,
                'radius_meter' => 50,
                'kapasitas' => 20,
                'fasilitas' => 'AC, WiFi 100 Mbps, Smart TV, Meja Diskusi',
            ]
        );

        $ruangan4 = Ruangan::updateOrCreate(
            ['nama_ruangan' => 'Ruangan Hijau & Putih (Gedung 2)'],
            [
                'lokasi' => 'PT Inovindo Media dan Digital - Gedung 2',
                'deskripsi' => 'Ruangan hijau & putih Gedung 2 Inovindo Academy.',
                'latitude' => -0.947200,
                'longitude' => 100.417300,
                'radius_meter' => 50,
                'kapasitas' => 30,
                'fasilitas' => 'AC, WiFi 100 Mbps, Workstation PC, Proyektor HD',
            ]
        );

        $ruangan5 = Ruangan::updateOrCreate(
            ['nama_ruangan' => 'Ruangan Impian (Gedung 2)'],
            [
                'lokasi' => 'PT Inovindo Media dan Digital - Gedung 2',
                'deskripsi' => 'Ruangan impian Gedung 2 Inovindo Academy.',
                'latitude' => -0.947250,
                'longitude' => 100.417350,
                'radius_meter' => 50,
                'kapasitas' => 20,
                'fasilitas' => 'AC, WiFi 100 Mbps, Studio Lighting, Audio Interface',
            ]
        );

        $ruangan6 = Ruangan::updateOrCreate(
            ['nama_ruangan' => 'Ruangan Belakang (Gedung 2)'],
            [
                'lokasi' => 'PT Inovindo Media dan Digital - Gedung 2',
                'deskripsi' => 'Ruangan belakang Gedung 2 Inovindo Academy.',
                'latitude' => -0.947300,
                'longitude' => 100.417400,
                'radius_meter' => 50,
                'kapasitas' => 20,
                'fasilitas' => 'AC, WiFi 100 Mbps, Workstation PC',
            ]
        );

        // Data Peserta Magang (Hanya real pendaftaran)
        $dataPeserta = [];

        $now = Carbon::now();
        $periode = $now->format('Y-m');

        // Array seluruh 6 ruangan master
        $allRuangans = [$ruangan1, $ruangan2, $ruangan3, $ruangan4, $ruangan5, $ruangan6];

        foreach ($dataPeserta as $index => $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password'),
                    'role' => 'mahasiswa',
                ]
            );

            $peserta = PesertaMagang::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $item['name'],
                    'email' => $item['email'],
                    'institusi' => $item['institusi'],
                    'universitas' => $item['institusi'],
                    'program' => $item['program'],
                    'jurusan' => $item['program'],
                    'no_hp' => $item['no_hp'],
                    'periode_mulai' => $now->copy()->startOfMonth(),
                    'periode_selesai' => $now->copy()->addMonths(3),
                    'tanggal_mulai' => $now->copy()->startOfMonth(),
                    'tanggal_selesai' => $now->copy()->addMonths(3),
                    'status' => 'aktif',
                    'provinsi' => 'Sumatera Barat',
                    'kota' => 'Padang',
                    'alamat' => 'Jl. Khatib Sulaiman No. 42, Padang',
                ]
            );

            // Perhitungan skor total
            $skorTotal = round(($item['skor_kehadiran'] * 0.4) + ($item['skor_tugas'] * 0.3) + ($item['skor_evaluasi'] * 0.3), 1);

            PerformaPeserta::updateOrCreate(
                [
                    'peserta_magang_id' => $peserta->id,
                    'periode' => $periode,
                ],
                [
                    'total_hari' => 21,
                    'total_hadir' => $item['hadir'],
                    'total_telat' => $item['telat'],
                    'total_alpha' => $item['alpha'],
                    'skor_kehadiran' => $item['skor_kehadiran'],
                    'skor_tugas' => $item['skor_tugas'],
                    'skor_evaluasi' => $item['skor_evaluasi'],
                    'skor_ketepatan' => max(100 - ($item['telat'] * 5), 50),
                    'skor_total' => $skorTotal,
                    'ranking' => $index + 1,
                    'tanggal' => $now->toDateString(),
                    'kategori' => $skorTotal >= 85 ? 'Sangat Baik' : ($skorTotal >= 70 ? 'Baik' : 'Perlu Pembinaan'),
                    'catatan' => $skorTotal < 70 ? 'Perlu pembinaan kedisiplinan dan evaluasi kehadiran mingguan.' : 'Konsisten dan berkinerja unggul.',
                ]
            );

            // Buat riwayat absensi 14 hari terakhir didistribusikan ke seluruh 6 ruangan
            for ($d = 14; $d >= 0; $d--) {
                $tgl = $now->copy()->subDays($d);
                if ($tgl->isSunday() && $d > 0) continue; // skip hari minggu lampau, simpan contoh presensi jika d=0 atau hari kerja

                $targetRuangan = $allRuangans[($index + $d) % count($allRuangans)];

                // Tentukan lokasi GPS presensi peserta (normal vs luar radius)
                $isLuarRadius = ($index === 6 && $d === 2) || ($index === 7 && $d === 3);
                $noiseScale = $isLuarRadius ? 0.0025 : 0.00015; // 0.0025 ~ 250m, 0.00015 ~ 15m

                $latNoise = $targetRuangan->latitude + ((($index * 7 + $d * 13) % 5 - 2) * $noiseScale);
                $lonNoise = $targetRuangan->longitude + ((($index * 11 + $d * 17) % 5 - 2) * $noiseScale);

                // Jarak riil Haversine
                $dLat = deg2rad($targetRuangan->latitude - $latNoise);
                $dLon = deg2rad($targetRuangan->longitude - $lonNoise);
                $a = sin($dLat / 2) ** 2 + cos(deg2rad($latNoise)) * cos(deg2rad($targetRuangan->latitude)) * sin($dLon / 2) ** 2;
                $jarak = round(6371000 * 2 * atan2(sqrt($a), sqrt(1 - $a)));
                if ($jarak < 10) $jarak = mt_rand(12, 48);

                $isTelat = ($item['telat'] > 3 && $d % 2 === 0);
                $jamMasuk = $isTelat ? sprintf('09:%02d:00', mt_rand(10, 35)) : sprintf('08:%02d:00', mt_rand(5, 25));
                $jamKeluar = sprintf('17:%02d:00', mt_rand(0, 30));
                $status = $isTelat ? 'telat' : 'hadir';

                $keterangan = $isLuarRadius
                    ? 'Presensi tercatat (Di luar radius ' . $jarak . ' m dari ' . $targetRuangan->nama_ruangan . ').'
                    : 'Presensi tervalidasi (Dalam radius ' . $jarak . ' m dari ' . $targetRuangan->nama_ruangan . ').';

                Absensi::updateOrCreate(
                    [
                        'peserta_magang_id' => $peserta->id,
                        'tanggal' => $tgl->toDateString(),
                    ],
                    [
                        'ruangan_id' => $targetRuangan->id,
                        'jam_masuk' => $jamMasuk,
                        'jam_keluar' => $jamKeluar,
                        'latitude' => $latNoise,
                        'longitude' => $lonNoise,
                        'jarak_meter' => $jarak,
                        'status' => $status,
                        'lokasi' => $targetRuangan->nama_ruangan,
                        'keterangan' => $keterangan,
                    ]
                );
            }

            // Buat Briefing Pagi & Sore untuk 3 hari terakhir
            for ($b = 2; $b >= 0; $b--) {
                $tglBriefing = $now->copy()->subDays($b);
                if ($tglBriefing->isWeekend()) continue;

                // Briefing Pagi
                AbsensiBriefing::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'tanggal' => $tglBriefing->toDateString(),
                        'jenis' => 'pagi',
                    ],
                    [
                        'jam' => '08:15:00',
                        'status' => 'selesai',
                        'rencana_kerja' => '1. Menyelesaikan slicing UI modul dashboard magang.\n2. Integrasi API geolocation & leaflet map.\n3. Testing respon form briefing.',
                        'catatan' => 'Target selesai sebelum pukul 15.00',
                        'catatan_mentor' => 'Bagus, lanjutkan koordinasi dengan tim backend.',
                        'nilai_review' => 90,
                    ]
                );

                // Briefing Sore (untuk hari kemarin dan sebelumnya)
                if ($b > 0) {
                    AbsensiBriefing::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'tanggal' => $tglBriefing->toDateString(),
                            'jenis' => 'sore',
                        ],
                        [
                            'jam' => '16:45:00',
                            'status' => 'selesai',
                            'rencana_kerja' => 'Semua target pagi tercapai 100%. Modul telah ditest di staging.',
                            'kendala' => 'Terdapat kendala minor pada akurasi GPS di area indoor, diatasi dengan fallback IP geolocation.',
                            'catatan' => 'Siap untuk review mingguan.',
                            'catatan_mentor' => 'Solusi tepat, dokumentasikan di catatan teknis.',
                            'nilai_review' => 92,
                        ]
                    );
                }
            }
        }

        // 4. Buat Agenda Briefing Bersama & Booking Ruangan
        Briefing::updateOrCreate(
            ['topik' => 'Kick-off & Pengenalan Fitur Geofencing dan Leaderboard'],
            [
                'jenis' => 'pagi',
                'tanggal' => $now->toDateString(),
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '09:30:00',
                'pemateri' => 'Mentor Senior - PT Inovindo Media dan Digital',
                'ruangan_id' => $ruangan1->id,
            ]
        );

        JadwalRuangan::updateOrCreate(
            ['judul_kegiatan' => 'Workshop UI/UX & Digital Media Showcase'],
            [
                'ruangan_id' => $ruangan3->id,
                'user_id' => $admin->id,
                'tanggal' => $now->copy()->addDays(2)->toDateString(),
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '12:30:00',
                'penanggung_jawab' => 'Divisi Pelatihan Inovindo Academy',
                'keterangan' => 'Presentasi karya desain dan review portofolio peserta magang.',
                'status' => 'disetujui',
            ]
        );

        JadwalRuangan::updateOrCreate(
            ['judul_kegiatan' => 'Code Review & Sprint Planning Magang Web Dev'],
            [
                'ruangan_id' => $ruangan2->id,
                'user_id' => $admin->id,
                'tanggal' => $now->copy()->addDays(1)->toDateString(),
                'jam_mulai' => '13:30:00',
                'jam_selesai' => '15:30:00',
                'penanggung_jawab' => 'Lead Developer Inovindo',
                'keterangan' => 'Review merge request dan demonstrasi fitur baru.',
                'status' => 'disetujui',
            ]
        );
    }
}
