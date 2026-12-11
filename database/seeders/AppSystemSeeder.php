<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TataTertib;
use App\Models\Pengaturan;
use App\Models\LandingPageContent;

class AppSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Tata Tertib jika masih kosong
        if (TataTertib::count() === 0) {
            $rules = [
                [
                    'judul' => 'Kehadiran & Ketepatan Waktu',
                    'kategori' => 'Presensi & Kehadiran',
                    'icon' => '⏰',
                    'urutan' => 1,
                    'is_aktif' => true,
                    'deskripsi' => 'Ketentuan jam masuk kerja, briefing harian, dan toleransi keterlambatan.',
                    'poin_poin' => "Peserta wajib hadir sesuai dengan jadwal yang telah ditentukan perusahaan.\nDatang tepat waktu dan mengikuti briefing pagi (09:00 - 11:00 WIB).\nJika berhalangan hadir, wajib mengonfirmasi pembimbing / HRD melalui sistem izin & sakit.\nKeterlambatan & ketidakhadiran tanpa keterangan menjadi bahan evaluasi kelulusan.",
                ],
                [
                    'judul' => 'Penampilan & Kerapian',
                    'kategori' => 'Kerapian & Pakaian',
                    'icon' => '👔',
                    'urutan' => 2,
                    'is_aktif' => true,
                    'deskripsi' => 'Standar berpakaian profesional dan penggunaan ID card magang.',
                    'poin_poin' => "Menggunakan pakaian yang sopan, rapi, dan sesuai ketentuan perusahaan (baju berkerah / almamater).\nMenjaga kebersihan serta kerapian diri selama di lingkungan kantor.\nMenggunakan atribut atau kartu identitas (ID Card) magang selama jam kerja.",
                ],
                [
                    'judul' => 'Sikap & Etika Kerja',
                    'kategori' => 'Etika & Sikap',
                    'icon' => '💼',
                    'urutan' => 3,
                    'is_aktif' => true,
                    'deskripsi' => 'Norma kesopanan, komunikasi santun, dan kerja sama tim.',
                    'poin_poin' => "Bersikap sopan, ramah, dan menghargai seluruh staf, mentor, & sesama peserta.\nMenjaga komunikasi yang santun, terbuka, dan profesional baik lisan maupun pesan teks.\nTidak melakukan tindakan yang mengganggu kenyamanan & keamanan kerja.\nMenghargai perbedaan pendapat dan aktif berkolaborasi.",
                ],
                [
                    'judul' => 'Penggunaan Gadget',
                    'kategori' => 'Ketertiban Kerja',
                    'icon' => '📱',
                    'urutan' => 4,
                    'is_aktif' => true,
                    'deskripsi' => 'Penggunaan ponsel dan perangkat komunikasi selama jam kerja.',
                    'poin_poin' => "Menggunakan handphone & perangkat pribadi secara bijak selama jam kerja operasional.\nTidak menggunakan gadget untuk bermain game atau media sosial saat jam bimbingan/kerja.\nDilarang merekam atau memotret area kerja tanpa izin resmi.",
                ],
                [
                    'judul' => 'Kerahasiaan Data & Informasi',
                    'kategori' => 'Keamanan Informasi',
                    'icon' => '🔐',
                    'urutan' => 5,
                    'is_aktif' => true,
                    'deskripsi' => 'Perlindungan data internal, source code, dan privasi klien.',
                    'poin_poin' => "Menjaga kerahasiaan data, dokumen, akun, sistem, & source code milik PT Inovindo.\nDilarang keras menyebarkan kredensial atau informasi internal perusahaan kepada pihak luar.\nData & hasil pekerjaan selama magang hanya digunakan sesuai kepentingan resmi.",
                ],
                [
                    'judul' => 'Penggunaan Fasilitas & Ruangan',
                    'kategori' => 'Fasilitas & Ruangan',
                    'icon' => '🖥️',
                    'urutan' => 6,
                    'is_aktif' => true,
                    'deskripsi' => 'Pemeliharaan perangkat keras, kebersihan meja, dan fasilitas ruangan.',
                    'poin_poin' => "Menggunakan komputer, internet, ruangan, & fasilitas kantor dengan penuh tanggung jawab.\nMenjaga fasilitas agar tetap bersih, rapi, aman, dan mematikan perangkat setelah selesai.\nKerusakan fasilitas akibat kelalaian pribadi menjadi tanggung jawab peserta.",
                ],
                [
                    'judul' => 'Larangan Keras',
                    'kategori' => 'Larangan & Disiplin',
                    'icon' => '🚫',
                    'urutan' => 7,
                    'is_aktif' => true,
                    'deskripsi' => 'Tindakan yang dilarang keras di lingkungan PT Inovindo Media dan Digital.',
                    'poin_poin' => "Melakukan tindakan kecurangan presensi, titip absen, atau manipulasi GPS.\nMembawa atau menggunakan barang terlarang di lingkungan kerja.\nMelakukan perundungan (bullying), pelecehan, atau intimidasi dalam bentuk apa pun.\nMerusak fasilitas atau mencuri aset perusahaan.",
                ],
                [
                    'judul' => 'Tanggung Jawab Proyek & Pelaporan',
                    'kategori' => 'Pekerjaan & Tanggung Jawab',
                    'icon' => '📚',
                    'urutan' => 8,
                    'is_aktif' => true,
                    'deskripsi' => 'Kewajiban pengerjaan tugas, briefing harian, dan evaluasi berkala.',
                    'poin_poin' => "Menyelesaikan tugas project yang diberikan mentor secara tepat waktu.\nMengisi briefing pagi (rencana kerja) dan briefing sore (laporan capaian harian).\nAktif belajar dan proaktif berkonsultasi kepada mentor apabila menemukan kendala teknis.\nMenjaga nama baik institusi asal dan PT Inovindo Media dan Digital.",
                ],
                [
                    'judul' => 'Pelanggaran & Sanksi',
                    'kategori' => 'Sanksi',
                    'icon' => '⚠️',
                    'urutan' => 9,
                    'is_aktif' => true,
                    'deskripsi' => 'Konsekuensi dan tahapan sanksi atas pelanggaran tata tertib.',
                    'poin_poin' => "Teguran lisan untuk pelanggaran ringan tahap pertama.\nSurat Peringatan (SP) dan pengurangan nilai kedisiplinan pada evaluasi akhir.\nPelanggaran berat dapat mengakibatkan pengembalian peserta ke pihak sekolah/kampus (DO).",
                ],
            ];

            foreach ($rules as $r) {
                TataTertib::create($r);
            }
        }

        // 2. Seed Pengaturan Jam Masuk & Presensi
        $settings = [
            'jam_masuk_buka' => ['value' => '09:00', 'tipe' => 'time', 'label' => 'Jam Buka Presensi Masuk', 'keterangan' => 'Waktu dimulainya presensi masuk pagi.'],
            'jam_masuk_batas' => ['value' => '09:05', 'tipe' => 'time', 'label' => 'Batas Tepat Waktu (Jam Masuk)', 'keterangan' => 'Melebihi jam ini akan otomatis tercatat status Terlambat (Telat).'],
            'jam_pulang_minimal' => ['value' => '17:00', 'tipe' => 'time', 'label' => 'Jam Pulang Minimal', 'keterangan' => 'Check-out sebelum jam ini akan ditandai Pulang Cepat dan wajib mengisi alasan.'],
            'toleransi_menit' => ['value' => '5', 'tipe' => 'number', 'label' => 'Toleransi Menit Keterlambatan', 'keterangan' => 'Jumlah menit toleransi sebelum masuk kategori telat.'],
            'briefing_pagi_mulai' => ['value' => '09:00', 'tipe' => 'time', 'label' => 'Jam Buka Briefing Pagi', 'keterangan' => 'Form briefing pagi dapat diakses mulai jam ini.'],
            'briefing_pagi_selesai' => ['value' => '11:00', 'tipe' => 'time', 'label' => 'Batas Tutup Briefing Pagi', 'keterangan' => 'Lewat dari jam ini form briefing pagi ditutup dan tidak dapat diisi.'],
            'briefing_sore_mulai' => ['value' => '17:00', 'tipe' => 'time', 'label' => 'Jam Buka Briefing Sore', 'keterangan' => 'Form briefing sore dibuka untuk laporan hasil kerja.'],
            'briefing_sore_selesai' => ['value' => '19:00', 'tipe' => 'time', 'label' => 'Batas Tutup Briefing Sore', 'keterangan' => 'Batas akhir pengisian briefing sore harian.'],
        ];

        foreach ($settings as $key => $d) {
            Pengaturan::firstOrCreate(
                ['key' => $key],
                [
                    'value' => $d['value'],
                    'tipe' => $d['tipe'],
                    'label' => $d['label'],
                    'keterangan' => $d['keterangan'],
                ]
            );
        }

        // 3. Seed Konten Landing Page
        $landingContents = [
            // HERO
            'hero_badge' => ['section' => 'hero', 'value' => 'Platform Resmi Sistem Informasi Magang & Edukasi Digital', 'label' => 'Badge Atas Hero', 'tipe' => 'text'],
            'hero_title' => ['section' => 'hero', 'value' => 'Akselerasi Karir Digital di Inovindo Academy', 'label' => 'Judul Utama Hero', 'tipe' => 'text'],
            'hero_subtitle' => ['section' => 'hero', 'value' => 'Sistem manajemen terintegrasi untuk pendaftaran peserta magang, presensi berbasis lokasi GPS real-time, pelaporan project harian, serta penerbitan E-Sertifikat resmi terverifikasi.', 'label' => 'Subjudul Hero', 'tipe' => 'textarea'],
            'hero_cta_primary' => ['section' => 'hero', 'value' => 'Daftar Peserta Baru', 'label' => 'Teks Tombol Utama Hero', 'tipe' => 'text'],
            'hero_cta_secondary' => ['section' => 'hero', 'value' => 'Masuk ke Portal', 'label' => 'Teks Tombol Sekunder Hero', 'tipe' => 'text'],

            // STATS
            'stat_alumni_val' => ['section' => 'stats', 'value' => '500+', 'label' => 'Nilai Statistik Alumni', 'tipe' => 'text'],
            'stat_alumni_lbl' => ['section' => 'stats', 'value' => 'Alumni Peserta', 'label' => 'Label Statistik Alumni', 'tipe' => 'text'],
            'stat_kehadiran_val' => ['section' => 'stats', 'value' => '98.4%', 'label' => 'Nilai Statistik Kehadiran', 'tipe' => 'text'],
            'stat_kehadiran_lbl' => ['section' => 'stats', 'value' => 'Kehadiran GPS Verified', 'label' => 'Label Statistik Kehadiran', 'tipe' => 'text'],
            'stat_mitra_val' => ['section' => 'stats', 'value' => '45+', 'label' => 'Nilai Statistik Mitra', 'tipe' => 'text'],
            'stat_mitra_lbl' => ['section' => 'stats', 'value' => 'Mitra SMK & Kampus', 'label' => 'Label Statistik Mitra', 'tipe' => 'text'],

            // ALUR PENERIMAAN
            'alur_section_title' => ['section' => 'alur', 'value' => 'Alur Penerimaan Peserta Magang', 'label' => 'Judul Bagian Alur', 'tipe' => 'text'],
            'alur_section_desc' => ['section' => 'alur', 'value' => 'Tahapan resmi pendaftaran, seleksi berkas, wawancara, hingga penempatan ruangan kerja bagi mahasiswa & siswa SMK di PT Inovindo Media dan Digital.', 'label' => 'Deskripsi Bagian Alur', 'tipe' => 'textarea'],
            'alur_steps' => [
                'section' => 'alur',
                'label' => 'Daftar Tahapan Alur Penerimaan (JSON)',
                'tipe' => 'json',
                'value' => json_encode([
                    [
                        'step' => '1',
                        'icon' => '📝',
                        'title' => 'Pendaftaran Akun',
                        'desc' => 'Calon peserta membuat akun portal dengan email aktif dan mengisi biodata lengkap serta pilihan program keahlian.',
                    ],
                    [
                        'step' => '2',
                        'icon' => '📂',
                        'title' => 'Unggah Berkas',
                        'desc' => 'Unggah Surat Pengantar resmi dari Kampus/SMK, Transkrip Nilai / Rapor, dan tautan portofolio pendukung.',
                    ],
                    [
                        'step' => '3',
                        'icon' => '🔍',
                        'title' => 'Seleksi Administrasi',
                        'desc' => 'Tim HRD Inovindo memverifikasi keabsahan dokumen serta ketersediaan kuota divisi yang dituju.',
                    ],
                    [
                        'step' => '4',
                        'icon' => '💬',
                        'title' => 'Wawancara & Uji Teknis',
                        'desc' => 'Sesi konfirmasi minat, jadwal kerja magang, dan uji dasar kemampuan teknis bersama mentor pembimbing.',
                    ],
                    [
                        'step' => '5',
                        'icon' => '🎉',
                        'title' => 'Penerimaan Resmi (ACC)',
                        'desc' => 'Peserta yang lolos seleksi akan diterbitkan Surat Balasan Penerimaan Magang resmi berseri PT Inovindo.',
                    ],
                    [
                        'step' => '6',
                        'icon' => '🏢',
                        'title' => 'Onboarding & Penempatan',
                        'desc' => 'Peserta mengikuti pengenalan tata tertib, penempatan meja ruangan kerja, dan pemetaan mentor project.',
                    ],
                ], JSON_UNESCAPED_UNICODE),
            ],

            // KONTAK & INFO
            'kontak_email' => ['section' => 'kontak', 'value' => 'academy@inovindo.co.id', 'label' => 'Email Kontak', 'tipe' => 'text'],
            'kontak_telepon' => ['section' => 'kontak', 'value' => '+62 821-2345-6789', 'label' => 'Nomor WhatsApp / Telepon', 'tipe' => 'text'],
            'kontak_alamat' => ['section' => 'kontak', 'value' => 'Gedung PT Inovindo Media dan Digital, Jawa Barat, Indonesia', 'label' => 'Alamat Kantor', 'tipe' => 'text'],
        ];

        foreach ($landingContents as $key => $d) {
            LandingPageContent::firstOrCreate(
                ['key' => $key],
                [
                    'section' => $d['section'],
                    'value' => $d['value'],
                    'label' => $d['label'],
                    'tipe' => $d['tipe'],
                ]
            );
        }
    }
}
