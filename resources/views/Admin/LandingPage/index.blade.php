@extends('layouts.app')

@section('title', 'Kelola Konten Landing Page')
@section('subtitle', 'Kustomisasi teks hero, statistik utama, alur penerimaan magang, dan kontak pada halaman utama')

@section('content')

<div style="max-width:960px; margin:0 auto;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:14px;">
        <div>
            <h2 style="font-size:20px; margin-bottom:4px;">CMS Landing Page Inovindo Academy</h2>
            <p class="lead" style="font-size:13px; margin:0;">Perubahan yang disimpan di halaman ini akan langsung diperbarui secara dinamis di halaman depan (Landing Page).</p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-ghost" style="border:1px solid var(--line); background:#fff;">
                🌐 Buka Landing Page ↗
            </a>
        </div>
    </div>

    <form action="{{ route('admin.landing-page.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- SECTION 1: HERO SECTION -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-head">
                <div>
                    <h2>🚀 1. Bagian Banner Utama (Hero Section)</h2>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">Teks pertama yang dilihat pengunjung dan calon pendaftar magang</p>
                </div>
                <span class="tag gold">Hero Banner</span>
            </div>

            <div class="iv-form-group">
                <label>Teks Badge Atas</label>
                <input type="text" name="hero_badge" value="{{ old('hero_badge', $contents['hero_badge']->value ?? 'Platform Resmi Sistem Informasi Magang & Edukasi Digital') }}" class="iv-input">
            </div>

            <div class="iv-form-group">
                <label>Judul Utama (Headline)</label>
                <input type="text" name="hero_title" value="{{ old('hero_title', $contents['hero_title']->value ?? 'Akselerasi Karir Digital di Inovindo Academy') }}" class="iv-input" style="font-weight:700;">
            </div>

            <div class="iv-form-group">
                <label>Subjudul Deskripsi</label>
                <textarea name="hero_subtitle" rows="3" class="iv-input">{{ old('hero_subtitle', $contents['hero_subtitle']->value ?? 'Sistem manajemen terintegrasi untuk pendaftaran peserta magang, presensi berbasis lokasi GPS real-time, pelaporan project harian, serta penerbitan E-Sertifikat resmi terverifikasi.') }}</textarea>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label>Teks Tombol CTA Utama</label>
                    <input type="text" name="hero_cta_primary" value="{{ old('hero_cta_primary', $contents['hero_cta_primary']->value ?? 'Daftar Peserta Baru') }}" class="iv-input">
                </div>
                <div class="iv-form-group">
                    <label>Teks Tombol CTA Masuk</label>
                    <input type="text" name="hero_cta_secondary" value="{{ old('hero_cta_secondary', $contents['hero_cta_secondary']->value ?? 'Masuk ke Portal') }}" class="iv-input">
                </div>
            </div>
        </div>

        <!-- SECTION 2: STATISTIK & METRIK -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-head">
                <div>
                    <h2>📊 2. Statistik & Key Metrics</h2>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">Angka pencapaian alumni, tingkat kehadiran GPS, dan mitra sekolah/kampus</p>
                </div>
                <span class="tag gold">Metrics</span>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:16px;">
                <!-- Stat 1 -->
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:14px;">
                    <strong style="display:block; font-size:13px; margin-bottom:8px; color:var(--primary-dark);">Metrik 1 (Alumni)</strong>
                    <div class="iv-form-group" style="margin-bottom:8px;">
                        <label style="font-size:11px;">Nilai / Angka</label>
                        <input type="text" name="stat_alumni_val" value="{{ old('stat_alumni_val', $contents['stat_alumni_val']->value ?? '500+') }}" class="iv-input" style="font-weight:700;">
                    </div>
                    <div class="iv-form-group" style="margin-bottom:0;">
                        <label style="font-size:11px;">Label Keterangan</label>
                        <input type="text" name="stat_alumni_lbl" value="{{ old('stat_alumni_lbl', $contents['stat_alumni_lbl']->value ?? 'Alumni Peserta') }}" class="iv-input">
                    </div>
                </div>

                <!-- Stat 2 -->
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:14px;">
                    <strong style="display:block; font-size:13px; margin-bottom:8px; color:#0284c7;">Metrik 2 (Kehadiran GPS)</strong>
                    <div class="iv-form-group" style="margin-bottom:8px;">
                        <label style="font-size:11px;">Nilai / Angka</label>
                        <input type="text" name="stat_kehadiran_val" value="{{ old('stat_kehadiran_val', $contents['stat_kehadiran_val']->value ?? '98.4%') }}" class="iv-input" style="font-weight:700;">
                    </div>
                    <div class="iv-form-group" style="margin-bottom:0;">
                        <label style="font-size:11px;">Label Keterangan</label>
                        <input type="text" name="stat_kehadiran_lbl" value="{{ old('stat_kehadiran_lbl', $contents['stat_kehadiran_lbl']->value ?? 'Kehadiran GPS Verified') }}" class="iv-input">
                    </div>
                </div>

                <!-- Stat 3 -->
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:14px;">
                    <strong style="display:block; font-size:13px; margin-bottom:8px; color:#d97706;">Metrik 3 (Mitra Sekolah & Kampus)</strong>
                    <div class="iv-form-group" style="margin-bottom:8px;">
                        <label style="font-size:11px;">Nilai / Angka</label>
                        <input type="text" name="stat_mitra_val" value="{{ old('stat_mitra_val', $contents['stat_mitra_val']->value ?? '45+') }}" class="iv-input" style="font-weight:700;">
                    </div>
                    <div class="iv-form-group" style="margin-bottom:0;">
                        <label style="font-size:11px;">Label Keterangan</label>
                        <input type="text" name="stat_mitra_lbl" value="{{ old('stat_mitra_lbl', $contents['stat_mitra_lbl']->value ?? 'Mitra SMK & Kampus') }}" class="iv-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: ALUR PENERIMAAN MAHASISWA PESERTA MAGANG -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-head">
                <div>
                    <h2>🗺️ 3. Alur Penerimaan Mahasiswa & Peserta Magang</h2>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">Tahapan seleksi dan penempatan yang tampil di landing page &amp; panduan peserta</p>
                </div>
                <span class="tag gold">Alur 6 Langkah</span>
            </div>

            <div class="iv-form-group">
                <label>Judul Bagian Alur</label>
                <input type="text" name="alur_section_title" value="{{ old('alur_section_title', $contents['alur_section_title']->value ?? 'Alur Penerimaan Peserta Magang') }}" class="iv-input">
            </div>

            <div class="iv-form-group">
                <label>Deskripsi Bagian Alur</label>
                <textarea name="alur_section_desc" rows="2" class="iv-input">{{ old('alur_section_desc', $contents['alur_section_desc']->value ?? 'Tahapan resmi pendaftaran, seleksi berkas, wawancara, hingga penempatan ruangan kerja bagi mahasiswa & siswa SMK di PT Inovindo Media dan Digital.') }}</textarea>
            </div>

            <div style="font-size:13.5px; font-weight:800; color:var(--text-main); margin:18px 0 10px 0;">
                Rincian Tahapan Alur Penerimaan (Langkah 1 s/d 6):
            </div>

            <div style="display:flex; flex-direction:column; gap:14px;">
                @foreach ($alurSteps as $idx => $step)
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <span class="iv-badge iv-badge-green" style="font-weight:700;">Langkah #{{ $idx + 1 }}</span>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <label style="font-size:11.5px; color:var(--text-muted);">Icon:</label>
                                <input type="text" name="step_icon[]" value="{{ $step['icon'] ?? '📌' }}" style="width:50px; text-align:center; padding:4px;" class="iv-input">
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 2fr; gap:12px;">
                            <div>
                                <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Nama Tahapan</label>
                                <input type="text" name="step_title[]" value="{{ $step['title'] ?? '' }}" class="iv-input" style="font-weight:700;">
                            </div>
                            <div>
                                <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Penjelasan / Prosedur Tahapan</label>
                                <input type="text" name="step_desc[]" value="{{ $step['desc'] ?? '' }}" class="iv-input">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- SECTION 4: TEKS BAGIAN GALERI KEBERSAMAAN -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-head">
                <div>
                    <h2>📸 4. Teks Bagian Galeri Kebersamaan</h2>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">Judul dan deskripsi pengantar pada seksi Galeri Dokumentasi di landing page</p>
                </div>
                <span class="tag gold">Galeri Header</span>
            </div>

            <div class="iv-form-group">
                <label>Judul Seksi Galeri</label>
                <input type="text" name="galeri_title" value="{{ old('galeri_title', $contents['galeri_title']->value ?? 'Galeri Kebersamaan Peserta Magang') }}" class="iv-input" style="font-weight:700;">
            </div>

            <div class="iv-form-group">
                <label>Deskripsi Seksi Galeri</label>
                <textarea name="galeri_desc" rows="2" class="iv-input">{{ old('galeri_desc', $contents['galeri_desc']->value ?? 'Suasana keceriaan dan semangat produktif peserta magang di kantor PT Inovindo Digital & Media.') }}</textarea>
            </div>
        </div>

        <!-- SECTION 5: KONTAK & INFORMASI -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-head">
                <div>
                    <h2>📞 5. Informasi Kontak & Alamat Kantor</h2>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">Data narahubung resmi yang tampil di footer landing page</p>
                </div>
                <span class="tag gold">Kontak</span>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:14px;">
                <div class="iv-form-group" style="margin-bottom:0;">
                    <label>Email Resmi</label>
                    <input type="email" name="kontak_email" value="{{ old('kontak_email', $contents['kontak_email']->value ?? 'info@inovindoacademy.com') }}" class="iv-input">
                </div>
                <div class="iv-form-group" style="margin-bottom:0;">
                    <label>Nomor WhatsApp / Telepon</label>
                    <input type="text" name="kontak_telepon" value="{{ old('kontak_telepon', $contents['kontak_telepon']->value ?? '+62 812-3456-7890') }}" class="iv-input">
                </div>
            </div>

            <div class="iv-form-group">
                <label>Alamat Kantor</label>
                <input type="text" name="kontak_alamat" value="{{ old('kontak_alamat', $contents['kontak_alamat']->value ?? 'Gedung PT Inovindo Digital & Media, Jawa Barat, Indonesia') }}" class="iv-input">
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:12px; margin-bottom:32px;">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-ghost">Preview Halaman Depan</a>
            <button type="submit" class="btn" style="padding:12px 28px; font-size:15px; font-weight:700;">
                💾 Simpan Teks &amp; Konten Landing Page
            </button>
        </div>

    </form>

    <!-- SECTION KHUSUS: MANAJEMEN FOTO GALERI KEBERSAMAAN PESERTA MAGANG -->
    <div class="card" id="section-galeri" style="margin-bottom:40px; border:2px solid rgba(16, 185, 129, 0.3); box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.1);">
        <div class="card-head" style="border-bottom:1px solid var(--line); padding-bottom:16px;">
            <div>
                <h2 style="font-size:18px; color:var(--text-main);">📸 Kelola Foto Galeri Kebersamaan Peserta Magang</h2>
                <p style="font-size:13px; color:var(--text-muted); margin-top:3px;">
                    Unggah foto baru atau hapus foto yang ada. Seluruh foto yang tersimpan di sini akan otomatis tayang di bagian <strong>Galeri Kebersamaan Peserta Magang</strong> pada Landing Page.
                </p>
            </div>
            <span class="iv-badge iv-badge-green" style="font-size:12px; font-weight:700;">
                {{ count($galleryPhotos) }} Foto Tayang
            </span>
        </div>

        <!-- FORM UNGGAH FOTO BARU -->
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:20px; margin:20px 0 28px 0;">
            <h3 style="font-size:15px; font-weight:800; color:var(--text-main); margin-bottom:14px; display:flex; align-items:center; gap:8px;">
                <span>➕</span> Tambah Foto Dokumentasi Baru ke Galeri
            </h3>

            <form action="{{ route('admin.landing-page.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="display:grid; grid-template-columns:1.2fr 1fr; gap:18px; align-items:start;">
                    <div>
                        <div class="iv-form-group" style="margin-bottom:12px;">
                            <label style="font-size:13px; font-weight:700;">Pilih File Foto <span style="color:var(--danger)">*</span></label>
                            <input type="file" name="foto" id="galleryFileInput" required accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" class="iv-input" onchange="previewGalleryImage(this)">
                            <small style="color:var(--text-muted); font-size:11.5px; display:block; margin-top:4px;">
                                Format: JPG, PNG, WEBP, atau GIF (Maksimal 5MB).
                            </small>
                        </div>

                        <div class="iv-form-group" style="margin-bottom:16px;">
                            <label style="font-size:13px; font-weight:700;">Teks Label / Overlay Foto</label>
                            <input type="text" name="caption" class="iv-input" placeholder="Misal: PT. INOVINDO DIGITAL MEDIA / Bimbingan Mentor IT" value="PT. INOVINDO DIGITAL MEDIA">
                            <small style="color:var(--text-muted); font-size:11.5px; display:block; margin-top:4px;">
                                Teks ini akan muncul sebagai badge transparan di atas foto pada landing page.
                            </small>
                        </div>

                        <button type="submit" class="btn" style="padding:10px 22px; font-weight:700;">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah &amp; Tambahkan ke Galeri
                        </button>
                    </div>

                    <!-- PREVIEW BOX -->
                    <div style="background:#fff; border:1.5px dashed #cbd5e1; border-radius:12px; height:180px; display:flex; flex-direction:column; align-items:center; justify-content:center; overflow:hidden; position:relative; text-align:center; padding:10px;">
                        <img id="galleryPreviewImg" src="" alt="Pratinjau Foto" style="display:none; width:100%; height:100%; object-fit:cover; border-radius:8px;">
                        <div id="galleryPreviewPlaceholder" style="color:var(--text-muted); font-size:12.5px;">
                            <div style="font-size:32px; margin-bottom:6px;">🖼️</div>
                            Pratinjau foto yang dipilih akan muncul di sini
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- DAFTAR FOTO YANG SEDANG TAYANG -->
        <div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h3 style="font-size:15px; font-weight:800; color:var(--text-main); margin:0;">
                    Daftar Foto Galeri Saat Ini ({{ count($galleryPhotos) }})
                </h3>
                <small style="color:var(--text-muted); font-size:12px;">Foto diurutkan sesuai urutan tampil di Landing Page</small>
            </div>

            @if(count($galleryPhotos) > 0)
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:16px;">
                    @foreach($galleryPhotos as $photo)
                        @php
                            $photoUrl = \Illuminate\Support\Str::startsWith($photo['gambar'] ?? '', ['http://', 'https://'])
                                ? $photo['gambar']
                                : asset($photo['gambar'] ?? 'images/logo.jpeg');
                        @endphp
                        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:var(--shadow-sm); display:flex; flex-direction:column; position:relative;">
                            <div style="position:relative; width:100%; height:140px; background:#0f172a; overflow:hidden;">
                                <img src="{{ $photoUrl }}" alt="{{ $photo['caption'] ?? 'Foto' }}" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='{{ asset('images/logo.jpeg') }}'">
                                <div style="position:absolute; bottom:0; left:0; right:0; background:linear-gradient(transparent, rgba(0,0,0,0.85)); color:#fff; font-size:10px; font-weight:700; padding:6px 10px; text-transform:uppercase; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    {{ $photo['caption'] ?? 'Galeri Inovindo' }}
                                </div>
                            </div>

                            <div style="padding:10px 12px; display:flex; align-items:center; justify-content:space-between; background:#fafafa; border-top:1px solid #f1f5f9;">
                                <span style="font-size:11px; color:var(--text-muted); font-family:monospace;">ID: {{ substr($photo['id'], 0, 8) }}</span>
                                <form action="{{ route('admin.landing-page.galeri.destroy', $photo['id']) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini dari galeri landing page?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 10px; font-size:11.5px;" title="Hapus foto ini">
                                        <i class="bi bi-trash3-fill me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align:center; padding:36px; background:#f8fafc; border:1.5px dashed #cbd5e1; border-radius:12px; color:var(--text-muted);">
                    <div style="font-size:36px; margin-bottom:8px;">📷</div>
                    <strong style="display:block; color:var(--text-main); font-size:14px; margin-bottom:4px;">Belum Ada Foto Dokumentasi</strong>
                    <p style="font-size:12.5px; margin:0;">Silakan gunakan formulir di atas untuk mengunggah foto dokumentasi kegiatan peserta magang.</p>
                </div>
            @endif
        </div>
    </div>

</div>

<script>
    function previewGalleryImage(input) {
        const previewImg = document.getElementById('galleryPreviewImg');
        const placeholder = document.getElementById('galleryPreviewPlaceholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            previewImg.src = '';
            previewImg.style.display = 'none';
            if (placeholder) placeholder.style.display = 'block';
        }
    }
</script>

@endsection
