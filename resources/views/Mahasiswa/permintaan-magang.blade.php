@extends('layouts.app')

@section('title', 'Permintaan Magang & Unggah Berkas')
@section('subtitle', 'Kelola berkas administrasi dan pantau status pengajuan penempatan magang Anda')

@push('styles')
<style>
    .permintaan-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 24px;
        align-items: start;
    }

    .card-box {
        background: var(--card, #ffffff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }

    .card-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main, #0f172a);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-subtitle {
        font-size: 13px;
        color: var(--text-muted, #64748b);
        margin-bottom: 20px;
        line-height: 1.5;
    }

    /* TIMELINE STYLES */
    .timeline {
        position: relative;
        padding-left: 34px;
        list-style: none;
        margin-top: 20px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        top: 8px;
        bottom: 8px;
        left: 12px;
        width: 2px;
        background: #e2e8f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 26px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: -34px;
        top: 2px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        z-index: 1;
        transition: all 0.3s ease;
    }

    .timeline-marker.completed {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
    }

    .timeline-marker.active {
        background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
        color: #ffffff;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.3);
        animation: pulseMarker 2s infinite;
    }

    .timeline-marker.pending {
        background: #f1f5f9;
        color: #94a3b8;
        border: 2px solid #cbd5e1;
    }

    @keyframes pulseMarker {
        0% { box-shadow: 0 0 0 0 rgba(15, 118, 110, 0.4); }
        70% { box-shadow: 0 0 0 8px rgba(15, 118, 110, 0); }
        100% { box-shadow: 0 0 0 0 rgba(15, 118, 110, 0); }
    }

    .timeline-content h4 {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--text-main, #0f172a);
        margin-bottom: 4px;
    }

    .timeline-content p {
        font-size: 12.5px;
        color: var(--text-muted, #64748b);
        line-height: 1.5;
    }

    /* BANNERS */
    .banner-status {
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .banner-diterima {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.25);
    }

    .banner-diproses {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border: 1px solid #bfdbfe;
        color: #1e40af;
    }

    .banner-ditolak {
        background: #fef2f2;
        border: 1px solid #fca5a5;
        color: #991b1b;
    }

    /* FORM STYLES */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main, #0f172a);
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        width: 100%;
        padding: 11px 14px;
        font-size: 13.5px;
        border-radius: 10px;
        border: 1.5px solid var(--line, #cbd5e1);
        background: #ffffff;
        color: var(--text-main, #0f172a);
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: #0f766e;
        box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.15);
    }

    .file-upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        padding: 16px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.25s ease;
        position: relative;
    }

    .file-upload-box:hover {
        border-color: #0f766e;
        background: #f0fdf4;
    }

    .file-upload-box.file-selected {
        border: 2px solid #10b981;
        background: #ecfdf5;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.12);
    }

    .file-upload-box input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-icon {
        font-size: 24px;
        color: #0f766e;
        margin-bottom: 4px;
    }

    .file-upload-text {
        font-size: 12.5px;
        color: #64748b;
    }

    .file-upload-text strong {
        color: #0f172a;
    }

    .uploaded-file-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        background: #f0fdf4;
        border: 1px solid #a7f3d0;
        border-radius: 8px;
        margin-top: 10px;
    }

    .uploaded-file-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .file-type-badge {
        padding: 4px 8px;
        border-radius: 6px;
        background: #10b981;
        color: #fff;
        font-weight: 800;
        font-size: 11px;
    }

    .file-details h5 {
        font-size: 12.5px;
        font-weight: 700;
        color: #065f46;
        margin: 0;
    }

    .file-details span {
        font-size: 11px;
        color: #047857;
    }

    .btn-submit {
        background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
        color: #ffffff;
        padding: 13px 24px;
        border-radius: 10px;
        font-size: 14.5px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        width: 100%;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 4px 14px rgba(15, 118, 110, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(15, 118, 110, 0.4);
    }

    .btn-submit.btn-success-state {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4) !important;
    }

    /* TIPS CARD STYLES */
    .tips-card {
        margin-top: 20px;
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1px solid #a7f3d0;
        border-radius: 12px;
        padding: 18px;
    }

    .tips-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .tips-head h4 {
        font-size: 14.5px;
        font-weight: 800;
        color: #065f46;
        margin: 0;
    }

    .tips-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .tips-list li {
        display: flex;
        align-items: start;
        gap: 10px;
        font-size: 12px;
        color: #047857;
        line-height: 1.5;
        margin-bottom: 10px;
    }

    .tips-list li:last-child {
        margin-bottom: 0;
    }

    .tips-badge {
        background: #10b981;
        color: #fff;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10.5px;
        font-weight: bold;
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* IN-PAGE TOAST NOTIFICATION CONTAINER */
    #customToastContainer {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }

    .custom-toast {
        pointer-events: auto;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(16, 185, 129, 0.4);
        box-shadow: 0 12px 30px -5px rgba(16, 185, 129, 0.25), 0 4px 12px rgba(0, 0, 0, 0.08);
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 320px;
        max-width: 440px;
        animation: toastIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    .custom-toast.toast-error {
        border-color: rgba(239, 68, 68, 0.4);
        box-shadow: 0 12px 30px -5px rgba(239, 68, 68, 0.25);
    }

    .custom-toast.toast-hiding {
        animation: toastOut 0.3s ease forwards;
    }

    @keyframes toastIn {
        from { opacity: 0; transform: translateY(-20px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes toastOut {
        from { opacity: 1; transform: translateY(0) scale(1); }
        to { opacity: 0; transform: translateY(-20px) scale(0.95); }
    }

    .toast-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }

    .toast-error .toast-icon {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }

    .toast-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }

    .toast-desc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    @media (max-width: 900px) {
        .permintaan-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<!-- CUSTOM TOAST CONTAINER -->
<div id="customToastContainer"></div>

@if(session('success'))
    <div id="sessionSuccessAlert" class="banner-status banner-diterima animate-fade-in-down" style="margin-bottom:20px;">
        <span style="font-size:22px;">🎉</span>
        <div>
            <div style="font-size:15px; font-weight:800;">Berhasil Disimpan!</div>
            <div style="font-size:13px; opacity:0.95; line-height:1.4;">{{ session('success') }}</div>
        </div>
    </div>
@endif

<div class="permintaan-grid">

    <!-- LEFT COLUMN: STATUS PENGAJUAN & TIMELINE -->
    <div>
        <div class="card-box" id="cardStatusBox">
            <div class="card-title">
                <span>Status Pengajuan Magang</span>
                @php
                    $status = $peserta->status_pengajuan ?? 'Belum Lengkap';
                    $badgeClass = match($status) {
                        'Diproses' => 'iv-badge-blue',
                        'Diterima' => 'iv-badge-green',
                        'Ditolak' => 'iv-badge-danger',
                        default => 'iv-badge-warn'
                    };
                @endphp
                <span id="badgeStatusHeader" class="iv-badge {{ $badgeClass }}" style="font-size:13px; padding:6px 14px; font-weight:700;">
                    {{ $status === 'Diterima' ? '✔ Diterima (ACC)' : ($status === 'Diproses' ? '🟡 Diproses HRD' : $status) }}
                </span>
            </div>

            <div id="bannerStatusContainer">
                @if ($status === 'Diterima')
                    <div class="banner-status banner-diterima">
                        <span style="font-size:24px;">🎉</span>
                        <div>
                            <div style="font-size:15.5px; font-weight:800; margin-bottom:2px;">Selamat! Permintaan Magang Disetujui (ACC)</div>
                            <div style="font-size:12.5px; opacity:0.95; line-height:1.4;">
                                Permohonan magang Anda telah diverifikasi &amp; disetujui HRD. Anda resmi ditempatkan di divisi <strong>{{ $peserta->divisi_pilihan ?? 'Web Development' }}</strong>.
                            </div>
                        </div>
                    </div>
                @elseif ($status === 'Diproses')
                    <div class="banner-status banner-diproses">
                        <span style="font-size:24px;">⏳</span>
                        <div>
                            <div style="font-size:15px; font-weight:800; margin-bottom:2px;">🟡 Permohonan Magang Sedang Diproses HRD</div>
                            <div style="font-size:12.5px; line-height:1.4;">
                                Berkas permohonan magang Anda telah diterima oleh sistem. Tim HRD PT Inovindo Digital &amp; Media sedang meninjau dokumen &amp; ketersediaan penempatan divisi Anda.
                            </div>
                        </div>
                    </div>
                @elseif ($status === 'Ditolak')
                    <div class="banner-status banner-ditolak">
                        <span style="font-size:24px;">❌</span>
                        <div>
                            <div style="font-size:15px; font-weight:800; margin-bottom:2px;">Pengajuan Permintaan Magang Ditolak</div>
                            <div style="font-size:12.5px; line-height:1.4;">
                                Mohon maaf, permohonan magang Anda belum dapat disetujui oleh tim HRD pada saat ini. Silakan hubungi admin HRD untuk informasi lebih lanjut.
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <p class="card-subtitle">
                Progres peninjauan berkas permohonan magang dan verifikasi penempatan divisi Anda di PT Inovindo Digital &amp; Media.
            </p>

            @php
                $hasAccount = true;
                $hasBerkas = !empty($peserta->surat_pengantar);
                $isDiproses = in_array($status, ['Diproses', 'Diterima', 'Aktif']);
                $isInterview = !empty($peserta->wawancara_at);
                $isAccepted = in_array($status, ['Diterima', 'Aktif']);
                $isOnboarded = $isAccepted && !empty($peserta->ruangan_id);
            @endphp

            <ul class="timeline">
                <!-- TAHAP 1 -->
                <li class="timeline-item">
                    <div class="timeline-marker completed">✓</div>
                    <div class="timeline-content">
                        <h4>1. Registrasi Akun Portal</h4>
                        <p>Akun peserta magang aktif dan terdaftar di portal Inovindo Academy.</p>
                    </div>
                </li>

                <!-- TAHAP 2 -->
                <li class="timeline-item">
                    <div class="timeline-marker {{ $hasBerkas || $isDiproses ? 'completed' : 'active' }}">
                        {{ $hasBerkas || $isDiproses ? '✓' : '2' }}
                    </div>
                    <div class="timeline-content">
                        <h4>2. Unggah Berkas &amp; Dokumen</h4>
                        <p>
                            @if($hasBerkas || $isDiproses)
                                Berkas surat pengantar dan dokumen persyaratan berhasil dikirim ke sistem.
                            @else
                                Silakan lengkapi dan unggah Surat Pengantar Kampus/Sekolah pada formulir di samping.
                            @endif
                        </p>
                    </div>
                </li>

                <!-- TAHAP 3 -->
                <li class="timeline-item">
                    <div class="timeline-marker {{ $isDiproses ? ($isInterview || $isAccepted ? 'completed' : 'active') : 'pending' }}">
                        {{ ($isInterview || $isAccepted) ? '✓' : '3' }}
                    </div>
                    <div class="timeline-content">
                        <h4>3. Verifikasi Dokumen &amp; Seleksi</h4>
                        <p>
                            @if($isAccepted || $isInterview)
                                Berkas persyaratan lolos seleksi dan verifikasi kualifikasi admin &amp; HRD.
                            @elseif($isDiproses)
                                Tim HRD sedang meninjau dokumen &amp; ketersediaan kuota divisi magang.
                            @else
                                Menunggu pengunggahan dokumen lengkap dari peserta.
                            @endif
                        </p>
                    </div>
                </li>

                <!-- TAHAP 4 -->
                <li class="timeline-item">
                    <div class="timeline-marker {{ $isInterview || $isAccepted ? 'completed' : ($isDiproses ? 'active' : 'pending') }}">
                        {{ ($isInterview || $isAccepted) ? '✓' : '4' }}
                    </div>
                    <div class="timeline-content">
                        <h4>4. Wawancara / Uji Teknis</h4>
                        <p>
                            @if($peserta->wawancara_at)
                                Dijadwalkan pada: <strong>{{ \Carbon\Carbon::parse($peserta->wawancara_at)->translatedFormat('d F Y, H:i') }} WIB</strong>
                            @elseif($isAccepted)
                                Tahap wawancara &amp; konfirmasi kesiapan teknis selesai.
                            @elseif($isDiproses)
                                Jadwal wawancara akan diumumkan setelah peninjauan berkas.
                            @else
                                Menunggu hasil seleksi kelengkapan berkas.
                            @endif
                        </p>
                    </div>
                </li>

                <!-- TAHAP 5 -->
                <li class="timeline-item">
                    <div class="timeline-marker {{ $isAccepted ? 'completed' : ($isInterview ? 'active' : 'pending') }}">
                        {{ $isAccepted ? '✓' : '5' }}
                    </div>
                    <div class="timeline-content">
                        <h4>5. Penerimaan Resmi (ACC)</h4>
                        <p>
                            @if($isAccepted)
                                Selamat! Permohonan magang Anda disetujui (ACC) oleh PT Inovindo Digital &amp; Media.
                            @else
                                Penerbitan Surat Penerimaan Resmi (ACC) oleh manajemen Inovindo.
                            @endif
                        </p>
                    </div>
                </li>

                <!-- TAHAP 6 -->
                <li class="timeline-item">
                    <div class="timeline-marker {{ $isOnboarded ? 'completed' : ($isAccepted ? 'active' : 'pending') }}">
                        {{ $isOnboarded ? '✓' : '6' }}
                    </div>
                    <div class="timeline-content">
                        <h4>6. Onboarding &amp; Penempatan Ruangan</h4>
                        <p>
                            @if($isOnboarded)
                                Resmi ditempatkan di <strong>{{ $peserta->ruangan->nama_ruangan ?? 'Ruangan Magang' }}</strong> (Divisi: {{ $peserta->divisi_pilihan ?? 'Umum' }}).
                            @elseif($isAccepted)
                                Menunggu alokasi ruangan kerja dan orientasi budaya kerja industri.
                            @else
                                Pembagian ruangan kerja, mentor, dan orientasi proyek nyata.
                            @endif
                        </p>
                    </div>
                </li>
            </ul>

            @if(!empty($peserta->catatan_hrd))
                <div style="margin-top: 24px; padding: 14px; background: #FFFBEB; border: 1px solid #FCD34D; border-radius: 8px; font-size: 13px; color: #92400E;">
                    <strong>Catatan dari HRD Inovindo:</strong><br>
                    {{ $peserta->catatan_hrd }}
                </div>
            @endif
        </div>

        <!-- TIPS ACC MAGANG DI PT INOVINDO DIGITAL & MEDIA -->
        <div class="tips-card">
            <div class="tips-head">
                <span style="font-size:20px;">💡</span>
                <h4>Tips Agar Pengajuan Disetujui (ACC) HRD</h4>
            </div>
            <ul class="tips-list">
                <li>
                    <span class="tips-badge">1</span>
                    <div>
                        <strong>Surat Pengantar Resmi:</strong> Pastikan Surat Pengantar Kampus/Sekolah mencantumkan periode magang dan ditujukan resmi ke <em>PT Inovindo Digital &amp; Media</em>.
                    </div>
                </li>
                <li>
                    <span class="tips-badge">2</span>
                    <div>
                        <strong>Cantumkan Link Portofolio / CV Online:</strong> Isikan link LinkedIn, GitHub, Behance, atau Google Drive karya terbaik Anda untuk nilai tambah di mata HRD.
                    </div>
                </li>
                <li>
                    <span class="tips-badge">3</span>
                    <div>
                        <strong>Pilih Divisi Sesuai Keahlian:</strong> Sesuaikan pilihan divisi (Web Dev, Mobile, UI/UX, Marketing, Network) dengan minat dan latar belakang pendidikan Anda.
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <!-- RIGHT COLUMN: FORM UNGGAH BERKAS -->
    <div class="card-box" id="formCardBox">
        <div class="card-title">Formulir Pengajuan &amp; Unggah Berkas</div>
        <p class="card-subtitle">
            Lengkapi dokumen persyaratan berikut untuk mempercepat proses penempatan magang Anda.
        </p>

        <form action="/peserta-magang/permintaan-magang" method="POST" enctype="multipart/form-data" id="formPermintaanMagang">
            @csrf

            <!-- DIVISI PILIHAN -->
            <div class="form-group">
                <label for="divisi_pilihan">Divisi Magang yang Diminati <span style="color:red;">*</span></label>
                <select name="divisi_pilihan" id="divisi_pilihan" class="form-select" required>
                    <option value="" disabled {{ empty($peserta->divisi_pilihan) ? 'selected' : '' }}>-- Pilih Divisi Magang --</option>
                    <option value="Web Development" {{ ($peserta->divisi_pilihan ?? '') == 'Web Development' ? 'selected' : '' }}>Web Development (PHP / Laravel / JS)</option>
                    <option value="Mobile Development" {{ ($peserta->divisi_pilihan ?? '') == 'Mobile Development' ? 'selected' : '' }}>Mobile Application (Flutter / Android)</option>
                    <option value="UI/UX Design" {{ ($peserta->divisi_pilihan ?? '') == 'UI/UX Design' ? 'selected' : '' }}>UI/UX &amp; Product Design</option>
                    <option value="Digital Marketing" {{ ($peserta->divisi_pilihan ?? '') == 'Digital Marketing' ? 'selected' : '' }}>Digital Marketing &amp; Content Creator</option>
                    <option value="Graphic Design" {{ ($peserta->divisi_pilihan ?? '') == 'Graphic Design' ? 'selected' : '' }}>Graphic Design &amp; Multimedia</option>
                    <option value="IT Support & Network" {{ ($peserta->divisi_pilihan ?? '') == 'IT Support & Network' ? 'selected' : '' }}>IT Support &amp; Network Engineer</option>
                </select>
            </div>

            <!-- SURAT PENGANTAR -->
            <div class="form-group">
                <label>Surat Pengantar / Permohonan Magang (Kampus/Sekolah) <span style="color:red;">*</span></label>
                <div class="file-upload-box {{ $peserta->surat_pengantar ? 'file-selected' : '' }}" id="box_surat_pengantar">
                    <input type="file" name="surat_pengantar" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="previewFile(this, 'box_surat_pengantar', 'text_surat_pengantar')">
                    <div id="text_surat_pengantar">
                        @if($peserta->surat_pengantar)
                            <div class="file-upload-icon">✅</div>
                            <div class="file-upload-text">
                                <strong style="color:#065f46; font-size:13.5px;">✓ File Surat Pengantar Tersimpan!</strong><br>
                                <span style="color:#047857;">Klik atau tarik file baru ke sini jika ingin mengganti file.</span>
                            </div>
                        @else
                            <div class="file-upload-icon">📁</div>
                            <div class="file-upload-text">
                                <strong>Klik atau tarik file ke sini</strong><br>
                                Format: PDF, DOCX, atau JPG/PNG (Maks 5MB)
                            </div>
                        @endif
                    </div>
                </div>
                @if($peserta->surat_pengantar)
                    @php
                        $suratUrl = \Illuminate\Support\Str::startsWith($peserta->surat_pengantar, ['http://', 'https://']) 
                            ? $peserta->surat_pengantar 
                            : (\Illuminate\Support\Str::startsWith($peserta->surat_pengantar, ['uploads/', 'storage/']) 
                                ? asset($peserta->surat_pengantar) 
                                : asset('storage/' . $peserta->surat_pengantar));
                    @endphp
                    <div class="uploaded-file-card">
                        <div class="uploaded-file-info">
                            <span class="file-type-badge">PDF</span>
                            <div class="file-details">
                                <h5>Surat Pengantar Magang</h5>
                                <span>✓ Berkas sudah tersimpan di sistem Inovindo</span>
                            </div>
                        </div>
                        <a href="{{ $suratUrl }}" target="_blank" class="iv-badge iv-badge-green" style="text-decoration:none; padding:6px 12px; font-weight:600;">Lihat File ↗</a>
                    </div>
                @endif
            </div>

            <!-- TRANSKRIP NILAI / RAPOR -->
            <div class="form-group">
                <label>Transkrip Nilai Terakhir / Rapor (Opsional)</label>
                <div class="file-upload-box {{ $peserta->transkrip_nilai ? 'file-selected' : '' }}" id="box_transkrip_nilai">
                    <input type="file" name="transkrip_nilai" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="previewFile(this, 'box_transkrip_nilai', 'text_transkrip_nilai')">
                    <div id="text_transkrip_nilai">
                        @if($peserta->transkrip_nilai)
                            <div class="file-upload-icon">✅</div>
                            <div class="file-upload-text">
                                <strong style="color:#065f46; font-size:13.5px;">✓ File Transkrip Nilai Tersimpan!</strong><br>
                                <span style="color:#047857;">Klik atau tarik file baru ke sini jika ingin mengganti file.</span>
                            </div>
                        @else
                            <div class="file-upload-icon">📄</div>
                            <div class="file-upload-text">
                                <strong>Klik atau tarik file Transkrip Nilai</strong><br>
                                Format: PDF atau Image (Maks 5MB)
                            </div>
                        @endif
                    </div>
                </div>
                @if($peserta->transkrip_nilai)
                    @php
                        $transkripUrl = \Illuminate\Support\Str::startsWith($peserta->transkrip_nilai, ['http://', 'https://']) 
                            ? $peserta->transkrip_nilai 
                            : (\Illuminate\Support\Str::startsWith($peserta->transkrip_nilai, ['uploads/', 'storage/']) 
                                ? asset($peserta->transkrip_nilai) 
                                : asset('storage/' . $peserta->transkrip_nilai));
                    @endphp
                    <div class="uploaded-file-card">
                        <div class="uploaded-file-info">
                            <span class="file-type-badge">DOC</span>
                            <div class="file-details">
                                <h5>Transkrip Nilai</h5>
                                <span>✓ Berkas sudah tersimpan di sistem</span>
                            </div>
                        </div>
                        <a href="{{ $transkripUrl }}" target="_blank" class="iv-badge iv-badge-green" style="text-decoration:none; padding:6px 12px; font-weight:600;">Lihat File ↗</a>
                    </div>
                @endif
            </div>

            <!-- LINK CV / PORTOFOLIO -->
            <div class="form-group">
                <label for="link_cv">Link Resume / CV / Portofolio Online (Opsional)</label>
                <input type="url" name="link_cv" id="link_cv" class="form-control" placeholder="https://linkedin.com/in/username atau link Google Drive/GitHub" value="{{ old('link_cv', $peserta->link_cv ?? '') }}">
            </div>

            <!-- BERKAS PENDUKUNG -->
            <div class="form-group">
                <label>Berkas Pendukung / Sertifikat Prestatif (Opsional)</label>
                <div class="file-upload-box {{ $peserta->berkas_pendukung ? 'file-selected' : '' }}" id="box_berkas_pendukung">
                    <input type="file" name="berkas_pendukung" accept=".pdf,.zip,.rar,.doc,.docx,.jpg,.jpeg,.png" onchange="previewFile(this, 'box_berkas_pendukung', 'text_berkas_pendukung')">
                    <div id="text_berkas_pendukung">
                        @if($peserta->berkas_pendukung)
                            <div class="file-upload-icon">✅</div>
                            <div class="file-upload-text">
                                <strong style="color:#065f46; font-size:13.5px;">✓ Berkas Pendukung Tersimpan!</strong><br>
                                <span style="color:#047857;">Klik atau tarik file baru ke sini jika ingin mengganti file.</span>
                            </div>
                        @else
                            <div class="file-upload-icon">📦</div>
                            <div class="file-upload-text">
                                <strong>Upload file ZIP/PDF sertifikat atau karya</strong><br>
                                Maksimal 5MB
                            </div>
                        @endif
                    </div>
                </div>
                @if($peserta->berkas_pendukung)
                    @php
                        $pendukungUrl = \Illuminate\Support\Str::startsWith($peserta->berkas_pendukung, ['http://', 'https://']) 
                            ? $peserta->berkas_pendukung 
                            : (\Illuminate\Support\Str::startsWith($peserta->berkas_pendukung, ['uploads/', 'storage/']) 
                                ? asset($peserta->berkas_pendukung) 
                                : asset('storage/' . $peserta->berkas_pendukung));
                    @endphp
                    <div class="uploaded-file-card">
                        <div class="uploaded-file-info">
                            <span class="file-type-badge">ZIP</span>
                            <div class="file-details">
                                <h5>Berkas Pendukung</h5>
                                <span>✓ Berkas sudah tersimpan di sistem</span>
                            </div>
                        </div>
                        <a href="{{ $pendukungUrl }}" target="_blank" class="iv-badge iv-badge-green" style="text-decoration:none; padding:6px 12px; font-weight:600;">Lihat File ↗</a>
                    </div>
                @endif
            </div>

            <!-- CATATAN -->
            <div class="form-group">
                <label for="catatan">Pesan / Catatan Tambahan untuk HRD</label>
                <textarea name="catatan" id="catatan" class="form-control" rows="3" placeholder="Tuliskan harapan atau catatan singkat seputar rencana pengajuan magang Anda...">{{ old('catatan', $peserta->tentang_saya ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn-submit" id="btnSubmitForm">
                <span>💾</span>
                <span id="btnTextLabel">Simpan &amp; Pengajuan Permintaan Magang</span>
            </button>
        </form>
    </div>

</div>

@push('scripts')
<script>
function showCustomToast(title, desc, isError = false) {
    const container = document.getElementById('customToastContainer');
    if (!container) return;

    if (isError && container.querySelector('.toast-error')) {
        return; // Prevent duplicate error toast spam
    }

    const toast = document.createElement('div');
    toast.className = `custom-toast ${isError ? 'toast-error' : ''}`;
    toast.innerHTML = `
        <div class="toast-icon">${isError ? '⚠️' : '🎉'}</div>
        <div>
            <div class="toast-title">${title}</div>
            <div class="toast-desc">${desc}</div>
        </div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('toast-hiding');
        setTimeout(() => toast.remove(), 300);
    }, 4500);
}

function previewFile(input, boxId, textId) {
    const box = document.getElementById(boxId);
    const textContainer = document.getElementById(textId);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);

        if (file.size > 5 * 1024 * 1024) {
            showCustomToast('File Terlalu Besar', `Ukuran file '${file.name}' (${fileSizeMB} MB) melebihi batas maksimal 5MB.`, true);
            input.value = '';
            return;
        }
        
        box.classList.remove('has-file');
        box.classList.add('file-selected');
        
        textContainer.innerHTML = `
            <div class="file-upload-icon">📄</div>
            <div class="file-upload-text">
                <strong style="color:#0f766e; font-size:13.5px;">✅ File Terpilih: ${file.name}</strong><br>
                <span style="color:#047857; font-weight:600;">Ukuran: ${fileSizeMB} MB — Siap Dikirim! Klik 'Simpan' di bawah.</span>
            </div>
        `;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formPermintaanMagang');
    const btnSubmit = document.getElementById('btnSubmitForm');
    const btnLabel = document.getElementById('btnTextLabel');

    if (form && btnSubmit) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            if (form.dataset.submitting === 'true') return;
            form.dataset.submitting = 'true';

            btnSubmit.style.opacity = '0.75';
            btnSubmit.style.pointerEvents = 'none';
            btnSubmit.disabled = true;
            if (btnLabel) btnLabel.innerText = 'Mengirim & Menyimpan Berkas...';

            try {
                const formData = new FormData(form);
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
                const targetUrl = form.getAttribute('action') || window.location.pathname;

                const response = await fetch(targetUrl, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }

                const resData = await response.json().catch(() => null);

                if (response.ok && resData && resData.status === 'success') {
                    btnSubmit.classList.add('btn-success-state');
                    if (btnLabel) btnLabel.innerText = '✓ Berkas Berhasil Dikirim ke HRD!';
                    
                    showCustomToast(
                        'Pengajuan Magang Berhasil!',
                        resData.message || 'Berkas permohonan magang Anda telah diterima & sedang diproses oleh HRD Inovindo.'
                    );

                    // Update UI State smoothly in real-time
                    const badgeHeader = document.getElementById('badgeStatusHeader');
                    if (badgeHeader) {
                        badgeHeader.className = 'iv-badge iv-badge-blue';
                        badgeHeader.innerText = '🟡 Diproses HRD';
                    }

                    const bannerContainer = document.getElementById('bannerStatusContainer');
                    if (bannerContainer) {
                        bannerContainer.innerHTML = `
                            <div class="banner-status banner-diproses animate-fade-in-up">
                                <span style="font-size:24px;">⏳</span>
                                <div>
                                    <div style="font-size:15px; font-weight:800; margin-bottom:2px;">🟡 Permohonan Magang Sedang Diproses HRD</div>
                                    <div style="font-size:12.5px; line-height:1.4;">
                                        Berkas permohonan magang Anda telah diterima oleh sistem. Tim HRD PT Inovindo Digital &amp; Media sedang meninjau dokumen &amp; ketersediaan penempatan divisi Anda.
                                    </div>
                                </div>
                            </div>
                        `;
                    }

                    const markerStep1 = document.getElementById('markerStep1');
                    const textStep1 = document.getElementById('textStep1');
                    if (markerStep1) {
                        markerStep1.className = 'timeline-marker completed';
                        markerStep1.innerText = '✓';
                    }
                    if (textStep1) {
                        textStep1.innerText = 'Berkas permohonan magang berhasil dikirim dan tersimpan di sistem.';
                    }

                    const markerStep2 = document.getElementById('markerStep2');
                    const textStep2 = document.getElementById('textStep2');
                    if (markerStep2) {
                        markerStep2.className = 'timeline-marker active';
                        markerStep2.innerText = '2';
                    }
                    if (textStep2) {
                        textStep2.innerText = 'Tim HRD Inovindo sedang meninjau kelayakan berkas dan ketersediaan kuota divisi.';
                    }

                    // Smooth scroll to top of card status
                    const cardStatus = document.getElementById('cardStatusBox');
                    if (cardStatus) {
                        cardStatus.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }

                    // Soft refresh window after 1.8s to load exact saved file badges
                    setTimeout(() => {
                        window.location.reload();
                    }, 1800);

                } else if (response.status === 422 && resData) {
                    const firstError = resData.message || (resData.errors ? Object.values(resData.errors)[0][0] : 'Formulir tidak valid');
                    showCustomToast('Gagal Pengisian', firstError, true);
                    resetBtn();
                } else if (resData && resData.message) {
                    showCustomToast('Pengajuan Gagal', resData.message, true);
                    resetBtn();
                } else {
                    showCustomToast('Terjadi Kesalahan', 'Gagal memproses pengajuan (Status ' + response.status + ').', true);
                    resetBtn();
                }
            } catch (err) {
                console.error('AJAX submit error:', err);
                showCustomToast('Gagal Koneksi', 'Gagal menghubungi server. Silakan coba beberapa saat lagi.', true);
                resetBtn();
            }

            function resetBtn() {
                btnSubmit.style.opacity = '1';
                btnSubmit.style.pointerEvents = 'auto';
                btnSubmit.disabled = false;
                if (btnLabel) btnLabel.innerText = 'Simpan & Pengajuan Permintaan Magang';
                form.dataset.submitting = 'false';
            }
        });
    }
});
</script>
@endpush

@endsection
