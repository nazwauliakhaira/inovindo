<?php

namespace App\Http\Controllers;

use App\Models\LandingPageContent;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    /**
     * Tampilan CMS Pengelolaan Landing Page untuk Admin
     */
    public function adminIndex()
    {
        $contents = LandingPageContent::all()->keyBy('key');

        $alurSteps = LandingPageContent::get('alur_steps', [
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
        ]);

        $defaultGallery = [
            ['id' => '1', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '2', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY'],
            ['id' => '3', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '4', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY BATCH 2026'],
        ];
        $galleryPhotos = LandingPageContent::get('gallery_photos', $defaultGallery);

        return view('Admin.LandingPage.index', compact('contents', 'alurSteps', 'galleryPhotos'));
    }

    /**
     * Simpan Perubahan Konten Landing Page oleh Admin
     */
    public function update(Request $request)
    {
        // 1. Hero
        if ($request->filled('hero_badge')) {
            LandingPageContent::set('hero_badge', $request->hero_badge, 'hero', 'Badge Atas Hero');
        }
        if ($request->filled('hero_title')) {
            LandingPageContent::set('hero_title', $request->hero_title, 'hero', 'Judul Utama Hero');
        }
        if ($request->filled('hero_subtitle')) {
            LandingPageContent::set('hero_subtitle', $request->hero_subtitle, 'hero', 'Subjudul Hero', 'textarea');
        }
        if ($request->filled('hero_cta_primary')) {
            LandingPageContent::set('hero_cta_primary', $request->hero_cta_primary, 'hero', 'Teks Tombol Utama');
        }
        if ($request->filled('hero_cta_secondary')) {
            LandingPageContent::set('hero_cta_secondary', $request->hero_cta_secondary, 'hero', 'Teks Tombol Masuk');
        }

        // 2. Stats
        if ($request->filled('stat_alumni_val')) {
            LandingPageContent::set('stat_alumni_val', $request->stat_alumni_val, 'stats', 'Nilai Statistik Alumni');
        }
        if ($request->filled('stat_alumni_lbl')) {
            LandingPageContent::set('stat_alumni_lbl', $request->stat_alumni_lbl, 'stats', 'Label Statistik Alumni');
        }
        if ($request->filled('stat_kehadiran_val')) {
            LandingPageContent::set('stat_kehadiran_val', $request->stat_kehadiran_val, 'stats', 'Nilai Statistik Kehadiran');
        }
        if ($request->filled('stat_kehadiran_lbl')) {
            LandingPageContent::set('stat_kehadiran_lbl', $request->stat_kehadiran_lbl, 'stats', 'Label Statistik Kehadiran');
        }
        if ($request->filled('stat_mitra_val')) {
            LandingPageContent::set('stat_mitra_val', $request->stat_mitra_val, 'stats', 'Nilai Statistik Mitra');
        }
        if ($request->filled('stat_mitra_lbl')) {
            LandingPageContent::set('stat_mitra_lbl', $request->stat_mitra_lbl, 'stats', 'Label Statistik Mitra');
        }

        // 3. Alur Penerimaan
        if ($request->filled('alur_section_title')) {
            LandingPageContent::set('alur_section_title', $request->alur_section_title, 'alur', 'Judul Bagian Alur');
        }
        if ($request->filled('alur_section_desc')) {
            LandingPageContent::set('alur_section_desc', $request->alur_section_desc, 'alur', 'Deskripsi Bagian Alur', 'textarea');
        }

        // Alur Steps (Array)
        if ($request->has('step_title')) {
            $steps = [];
            $stepTitles = $request->input('step_title', []);
            $stepDescs = $request->input('step_desc', []);
            $stepIcons = $request->input('step_icon', []);

            foreach ($stepTitles as $idx => $title) {
                if (!empty($title)) {
                    $steps[] = [
                        'step' => (string) ($idx + 1),
                        'icon' => $stepIcons[$idx] ?? '📌',
                        'title' => $title,
                        'desc' => $stepDescs[$idx] ?? '',
                    ];
                }
            }
            LandingPageContent::set('alur_steps', $steps, 'alur', 'Daftar Langkah Alur Penerimaan', 'json');
        }

        // 4. Galeri Kebersamaan
        if ($request->filled('galeri_title')) {
            LandingPageContent::set('galeri_title', $request->galeri_title, 'galeri', 'Judul Bagian Galeri');
        }
        if ($request->filled('galeri_desc')) {
            LandingPageContent::set('galeri_desc', $request->galeri_desc, 'galeri', 'Deskripsi Bagian Galeri', 'textarea');
        }

        // 5. Kontak
        if ($request->filled('kontak_email')) {
            LandingPageContent::set('kontak_email', $request->kontak_email, 'kontak', 'Email Kontak');
        }
        if ($request->filled('kontak_telepon')) {
            LandingPageContent::set('kontak_telepon', $request->kontak_telepon, 'kontak', 'Nomor Kontak');
        }
        if ($request->filled('kontak_alamat')) {
            LandingPageContent::set('kontak_alamat', $request->kontak_alamat, 'kontak', 'Alamat Kantor');
        }

        return back()->with('success', 'Konten landing page berhasil diperbarui! Perubahan langsung tayang di halaman utama.');
    }

    /**
     * Tambah Foto Dokumentasi Baru ke Galeri Kebersamaan
     */
    public function storeGalleryPhoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'caption' => 'nullable|string|max:100',
        ], [
            'foto.required' => 'Silakan pilih berkas foto yang ingin ditambahkan ke galeri.',
            'foto.image' => 'Berkas harus berupa gambar (JPG, PNG, JPEG, WEBP, atau GIF).',
            'foto.max' => 'Ukuran file foto maksimal adalah 5MB.',
        ]);

        $defaultGallery = [
            ['id' => '1', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '2', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY'],
            ['id' => '3', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '4', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY BATCH 2026'],
        ];
        $currentGallery = LandingPageContent::get('gallery_photos', $defaultGallery);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $destinationPath = public_path('uploads/galeri');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $filename = 'galeri_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $filename);

            $caption = $request->filled('caption') ? trim($request->caption) : 'PT. INOVINDO DIGITAL MEDIA';

            $newPhoto = [
                'id' => (string) uniqid(),
                'gambar' => 'uploads/galeri/' . $filename,
                'caption' => $caption,
            ];

            $currentGallery[] = $newPhoto;
            LandingPageContent::set('gallery_photos', $currentGallery, 'galeri', 'Daftar Foto Galeri Kebersamaan', 'json');

            return redirect()->route('admin.landing-page.index')
                ->with('success', 'Foto baru berhasil ditambahkan ke Galeri Kebersamaan!');
        }

        return back()->with('error', 'Gagal memproses unggahan foto.');
    }

    /**
     * Hapus Foto dari Galeri Kebersamaan
     */
    public function destroyGalleryPhoto($id)
    {
        $defaultGallery = [
            ['id' => '1', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '2', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY'],
            ['id' => '3', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '4', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY BATCH 2026'],
        ];
        $currentGallery = LandingPageContent::get('gallery_photos', $defaultGallery);

        $filtered = [];
        $found = false;
        foreach ($currentGallery as $photo) {
            if ($photo['id'] == $id) {
                $found = true;
                // Jika berkas berada di folder uploads, hapus dari disk
                if (isset($photo['gambar']) && \Illuminate\Support\Str::startsWith($photo['gambar'], 'uploads/galeri/')) {
                    $filePath = public_path($photo['gambar']);
                    if (file_exists($filePath)) {
                        @unlink($filePath);
                    }
                }
                continue;
            }
            $filtered[] = $photo;
        }

        LandingPageContent::set('gallery_photos', $filtered, 'galeri', 'Daftar Foto Galeri Kebersamaan', 'json');

        return redirect()->route('admin.landing-page.index')
            ->with('success', 'Foto galeri berhasil dihapus!');
    }
}
