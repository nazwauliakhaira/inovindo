@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('subtitle', 'Portal Utama & Ringkasan Aktivitas Magang')

@push('styles')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #7BCFE6 0%, #57E2A8 100%);
        border-radius: var(--radius-lg);
        padding: 32px 28px;
        color: #072533;
        margin-bottom: 28px;
        box-shadow: 0 12px 30px rgba(87, 226, 168, 0.3);
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -40px;
        width: 240px;
        height: 240px;
        background: rgba(255, 255, 255, 0.35);
        filter: blur(45px);
        border-radius: 50%;
        pointer-events: none;
    }

    .welcome-banner h2 {
        font-size: 26px;
        font-weight: 800;
        color: #072533;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .welcome-banner p {
        color: #0b384a;
        font-size: 15px;
        font-weight: 500;
        line-height: 1.6;
        margin-bottom: 20px;
        max-width: 600px;
    }

    .welcome-banner .btn-primary-gradient {
        background: #072533;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(7, 37, 51, 0.28);
        border: none;
        font-weight: 600;
        transition: all 0.25s ease;
    }

    .welcome-banner .btn-primary-gradient:hover {
        background: #0c384d;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(7, 37, 51, 0.38);
    }

    .welcome-banner .btn-secondary-light {
        background: #ffffff;
        color: #072533 !important;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        font-weight: 600;
        transition: all 0.25s ease;
    }

    .welcome-banner .btn-secondary-light:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    }

    .hero-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .summary-grid-student {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }

    .cols-student {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 24px;
        margin-bottom: 28px;
    }

    .metric-item {
        margin-bottom: 18px;
    }

    .metric-header {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .metric-header b { font-weight: 700; color: var(--text-primary); }
    .metric-header span { color: var(--text-secondary); font-weight: 600; }

    .track-bar {
        height: 10px;
        border-radius: var(--radius-full);
        background: var(--surface-subtle);
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .track-fill {
        display: block;
        height: 100%;
        background: linear-gradient(90deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: var(--radius-full);
        transition: width 0.6s ease;
    }

    @media (max-width: 1024px) {
        .cols-student { grid-template-columns: 1fr; }
        .summary-grid-student { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 640px) {
        .summary-grid-student { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

@php
    $jam = (int) date('H');
    $sapaan = $jam < 11 ? 'Selamat Pagi' : ($jam < 15 ? 'Selamat Siang' : ($jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
@endphp

<div class="animate-fade-in-up">
    <!-- Hero / Welcome Banner -->
    <section class="welcome-banner">
        <h2>{{ $sapaan }}, {{ auth()->user()->name ?? 'Peserta' }}!</h2>

        @if (!$absensiHariIni || !$absensiHariIni->jam_masuk)
            <p>Anda belum melakukan presensi hari ini. Jangan lupa untuk melakukan check-in GPS dan mengisi briefing pagi Anda.</p>
            <div class="hero-actions">
                <a class="btn-inovindo btn-primary-gradient" href="{{ route('mahasiswa.presensi') }}">
                    <i class="bi bi-geo-alt-fill me-1"></i> Catat Presensi Masuk
                </a>
                <a class="btn-inovindo btn-secondary-light" href="{{ route('mahasiswa.briefing.index') }}">
                    <i class="bi bi-journal-text me-1"></i> Isi Briefing Pagi
                </a>
            </div>
        @else
            <p>
                Presensi masuk Anda telah tercatat pada pukul <strong style="color:#044e3d; background:rgba(255,255,255,0.7); padding:2px 8px; border-radius:6px; font-weight:800;">{{ substr($absensiHariIni->jam_masuk, 0, 5) }} WIB</strong>. Tetap semangat dalam melaksanakan kegiatan magang!
            </p>
            <div class="hero-actions">
                @if (!$absensiHariIni->jam_keluar)
                    <a class="btn-inovindo btn-primary-gradient" href="{{ route('mahasiswa.presensi') }}">
                        <i class="bi bi-box-arrow-right me-1"></i> Catat Presensi Pulang
                    </a>
                @endif
                <a class="btn-inovindo btn-secondary-light" href="{{ route('mahasiswa.briefing.index') }}">
                    <i class="bi bi-journal-check me-1"></i> Isi Briefing Sore
                </a>
            </div>
        @endif
    </section>

    <!-- Stats Summary Cards -->
    <div class="summary-grid-student">
        <div class="stat-card-gradient stat-card-emerald">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Skor Performa</span>
                <i class="bi bi-lightning-charge-fill" style="font-size:22px;"></i>
            </div>
            <div style="font-size:32px; font-weight:800; line-height:1.1;">
                {{ $performa ? $performa->skor_total . '%' : '100%' }}
            </div>
            <div style="font-size:12px; margin-top:8px; opacity:0.85;">Akumulasi Performa Bulan Ini</div>
        </div>

        <div class="stat-card-gradient stat-card-blue">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Kehadiran Bulan Ini</span>
                <i class="bi bi-calendar-check-fill" style="font-size:22px;"></i>
            </div>
            <div style="font-size:32px; font-weight:800; line-height:1.1;">
                {{ $absensiBulanIni }} <span style="font-size:16px; opacity:0.8; font-weight:500;">hari</span>
            </div>
            <div style="font-size:12px; margin-top:8px; opacity:0.85;">Total Presensi Berhasil</div>
        </div>

        <div class="stat-card-gradient stat-card-amber">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Peringkat Kehadiran</span>
                <i class="bi bi-trophy-fill" style="font-size:22px;"></i>
            </div>
            <div style="font-size:32px; font-weight:800; line-height:1.1;">
                #{{ is_numeric($myRank) ? $myRank : '-' }}
            </div>
            <div style="font-size:12px; margin-top:8px; opacity:0.85;">Posisi Papan Peringkat</div>
        </div>

        <div class="stat-card-gradient stat-card-purple">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Briefing Hari Ini</span>
                <i class="bi bi-card-checklist" style="font-size:22px;"></i>
            </div>
            <div style="font-size:14px; font-weight:700; margin-top:6px; display:flex; flex-direction:column; gap:4px;">
                <div>Pagi: {!! $briefingPagi ? '<span class="badge-modern badge-success">Sudah</span>' : '<span class="badge-modern badge-warning">Belum</span>' !!}</div>
                <div>Sore: {!! $briefingSore ? '<span class="badge-modern badge-success">Sudah</span>' : '<span class="badge-modern badge-warning">Belum</span>' !!}</div>
            </div>
        </div>
    </div>

    <!-- Metrics & Quick Actions -->
    <div class="cols-student">
        <div class="card-modern">
            <div class="card-modern-header">
                <h3 class="card-modern-title"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Indikator Evaluasi Performa Saya</h3>
            </div>
            <div class="card-modern-body">
                <div class="metric-item">
                    <div class="metric-header">
                        <b>Kedisiplinan & Presensi (Bobot 40%)</b>
                        <span>{{ $performa->skor_kehadiran ?? 100 }}%</span>
                    </div>
                    <div class="track-bar">
                        <span class="track-fill" style="width: {{ $performa->skor_kehadiran ?? 100 }}%"></span>
                    </div>
                </div>

                <div class="metric-item">
                    <div class="metric-header">
                        <b>Kualitas & Ketepatan Tugas (Bobot 30%)</b>
                        <span>{{ $performa->skor_tugas ?? 100 }}%</span>
                    </div>
                    <div class="track-bar">
                        <span class="track-fill" style="width: {{ $performa->skor_tugas ?? 100 }}%"></span>
                    </div>
                </div>

                <div class="metric-item">
                    <div class="metric-header">
                        <b>Evaluasi Mentor & Keaktifan (Bobot 30%)</b>
                        <span>{{ $performa->skor_evaluasi ?? 100 }}%</span>
                    </div>
                    <div class="track-bar">
                        <span class="track-fill" style="width: {{ $performa->skor_evaluasi ?? 100 }}%"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-modern">
            <div class="card-modern-header">
                <h3 class="card-modern-title"><i class="bi bi-lightning-fill me-2 text-warning"></i>Pintasan Cepat</h3>
            </div>
            <div class="card-modern-body" style="display:flex; flex-direction:column; gap:12px;">
                <a href="{{ route('mahasiswa.presensi') }}" class="btn-inovindo btn-secondary-light" style="justify-content:flex-start; padding:12px 16px;">
                    <i class="bi bi-geo-alt-fill me-2 text-primary"></i> Presensi & Lokasi GPS
                </a>
                <a href="{{ route('mahasiswa.briefing.index') }}" class="btn-inovindo btn-secondary-light" style="justify-content:flex-start; padding:12px 16px;">
                    <i class="bi bi-journal-text me-2 text-primary"></i> Laporan Briefing Pagi & Sore
                </a>
                <a href="{{ route('mahasiswa.tugas') }}" class="btn-inovindo btn-secondary-light" style="justify-content:flex-start; padding:12px 16px;">
                    <i class="bi bi-briefcase-fill me-2 text-primary"></i> Manajemen & Pengumpulan Tugas
                </a>
                <a href="{{ route('mahasiswa.ruangan') }}" class="btn-inovindo btn-secondary-light" style="justify-content:flex-start; padding:12px 16px;">
                    <i class="bi bi-building me-2 text-primary"></i> Ruangan & Booking Kantor
                </a>
                <a href="{{ route('mahasiswa.profil') }}" class="btn-inovindo btn-secondary-light" style="justify-content:flex-start; padding:12px 16px;">
                    <i class="bi bi-person-circle me-2 text-primary"></i> Pengaturan Profil & Biodata
                </a>
            </div>
        </div>
    </div>

    <!-- Section Penempatan Ruangan Saya & Notifikasi Booking (Anti Bentrok) -->
    <div class="card-modern" style="margin-top: 24px; margin-bottom: 24px; border-top: 4px solid var(--primary);">
        <div class="card-modern-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div>
                <h3 class="card-modern-title" style="font-size:17px; display:flex; align-items:center; gap:8px;">
                    <span><i class="bi bi-building me-2 text-primary"></i>Penempatan Ruangan &amp; Booking Kantor</span>
                </h3>
                <p style="font-size:12.5px; color:var(--text-secondary); margin-top:2px;">
                    Lokasi penempatan kerja Anda, daftar teman seruangan, dan agenda booking agar aktivitas tidak bentrok.
                </p>
            </div>
            <a href="{{ route('mahasiswa.ruangan') }}" class="btn-inovindo btn-secondary-light" style="font-size:12.5px; padding:6px 14px;">
                <i class="bi bi-eye me-1"></i> Lihat Detail &amp; Penempatan Semua Ruangan →
            </a>
        </div>
        
        <div class="card-modern-body">
            @if (isset($bookingHariIniSaya) && $bookingHariIniSaya->isNotEmpty())
                <div style="background:#fef2f2; border:1.5px solid #fecaca; border-radius:var(--radius-md); padding:14px 18px; margin-bottom:18px; display:flex; align-items:flex-start; gap:12px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size:24px;"></i>
                    <div>
                        <strong style="color:#991b1b; font-size:13.5px; display:block;">PEMBERITAHUAN BENTROK KEGIATAN RUANGAN HARI INI:</strong>
                        @foreach ($bookingHariIniSaya as $b)
                            <div style="font-size:13px; color:#b91c1c; margin-top:4px;">
                                Ruangan tempat kerja Anda (<strong>{{ $ruanganSaya->nama_ruangan }}</strong>) dibooking hari ini untuk kegiatan <strong>"{{ $b->judul_kegiatan }}"</strong> pukul <strong>{{ substr($b->jam_mulai,0,5) }} - {{ substr($b->jam_selesai,0,5) }} WIB</strong> (PJ: {{ $b->penanggung_jawab ?: 'Admin Inovindo' }}). Mohon koordinasi penggunaan ruangan!
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <!-- Kotak Kiri: Ruangan Saya -->
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:18px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span style="font-size:12px; font-weight:800; text-transform:uppercase; color:var(--primary); letter-spacing:0.5px;">
                            <i class="bi bi-geo-alt-fill me-1"></i> Ruangan Kerja Saya
                        </span>
                        @if ($ruanganSaya)
                            <span class="badge-modern badge-success">Terdaftar</span>
                        @else
                            <span class="badge-modern badge-warning">Belum Plotting</span>
                        @endif
                    </div>

                    @if ($ruanganSaya)
                        <h4 style="font-size:18px; font-weight:800; color:var(--text-primary); margin-bottom:4px;">
                            {{ $ruanganSaya->nama_ruangan }}
                        </h4>
                        <div style="font-size:12.5px; color:var(--text-secondary); margin-bottom:12px;">
                            {{ $ruanganSaya->lokasi ?: 'PT Inovindo Digital & Media' }} &bull; Radius GPS: {{ $ruanganSaya->radius_meter ?: 50 }}m
                        </div>

                        <div style="font-size:12px; font-weight:700; color:var(--text-primary); margin-bottom:6px;">
                            <i class="bi bi-people-fill me-1"></i> Rekan Magang di Ruangan Ini ({{ $ruanganSaya->pesertaMagangs->count() }} Peserta):
                        </div>

                        <div style="display:flex; flex-wrap:wrap; gap:6px;">
                            <span style="font-size:11.5px; padding:3px 10px; background:#0F766E; color:#fff; border-radius:20px; font-weight:600;">
                                Anda ({{ auth()->user()->name }})
                            </span>
                            @forelse ($temanSeruangan as $t)
                                <span style="font-size:11.5px; padding:3px 10px; background:#e2e8f0; color:#334155; border-radius:20px; font-weight:600;">
                                    {{ $t->nama }}
                                </span>
                            @empty
                                <span style="font-size:12px; color:var(--text-secondary); font-style:italic;">Belum ada teman seruangan lain.</span>
                            @endforelse
                        </div>
                    @else
                        <p style="font-size:13px; color:var(--text-secondary); margin-top:6px;">
                            Admin belum menentukan ruangan kerja spesifik untuk Anda. Anda tetap dapat melakukan presensi di lokasi kantor Inovindo.
                        </p>
                    @endif
                </div>

                <!-- Kotak Kanan: Agenda Booking Terdekat -->
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:18px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span style="font-size:12px; font-weight:800; text-transform:uppercase; color:#0284c7; letter-spacing:0.5px;">
                            <i class="bi bi-calendar-event me-1"></i> Agenda Booking Mendatang
                        </span>
                        <span class="badge-modern badge-blue">{{ count($jadwalBooking ?? []) }} Jadwal</span>
                    </div>

                    @if (isset($jadwalBooking) && $jadwalBooking->isNotEmpty())
                        <div style="display:flex; flex-direction:column; gap:8px;">
                            @foreach ($jadwalBooking->take(3) as $jb)
                                <div style="font-size:12.5px; padding:8px 12px; background:#fff; border-radius:8px; border:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
                                    <div>
                                        <strong style="color:var(--text-primary);">{{ $jb->judul_kegiatan }}</strong>
                                        <div style="font-size:11.5px; color:var(--text-secondary);">
                                            <i class="bi bi-building me-1"></i> {{ $jb->ruangan->nama_ruangan ?? 'Ruangan' }} &bull; {{ \Carbon\Carbon::parse($jb->tanggal)->format('d M Y') }} ({{ substr($jb->jam_mulai,0,5) }}-{{ substr($jb->jam_selesai,0,5) }} WIB)
                                        </div>
                                    </div>
                                    <span style="font-size:11px; background:#e0f2fe; color:#0369a1; padding:2px 8px; border-radius:4px; font-weight:700;">
                                        {{ $jb->penanggung_jawab ?: 'Admin' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="font-size:12.5px; color:var(--text-secondary); padding:12px 0; text-align:center;">
                            Belum ada agenda booking khusus ruangan mendatang. Semua ruangan siap dipakai secara lancar.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Agenda Briefing Tatap Muka Mendatang -->
    <div class="card-modern" style="margin-top: 24px;">
        <div class="card-modern-header" style="display:flex; justify-content:space-between; align-items:center;">
            <h3 class="card-modern-title"><i class="bi bi-megaphone-fill me-2 text-warning"></i>Agenda Briefing Tatap Muka Mendatang</h3>
            <a href="{{ route('mahasiswa.briefing.index') }}" class="btn-inovindo btn-secondary-light" style="font-size:12px; padding:6px 12px;">Lihat Semua Briefing →</a>
        </div>
        <div class="card-modern-body">
            @if (isset($agendaBersama) && $agendaBersama->isNotEmpty())
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:16px;">
                    @foreach ($agendaBersama as $ag)
                        <div style="border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:16px; background:#fefce8; border-left:4px solid #f59e0b;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                                <span class="badge-modern badge-warning">{{ strtoupper($ag->jenis) }}</span>
                                <span style="font-size:12px; font-weight:700; color:#b45309;"><i class="bi bi-calendar3 me-1"></i> {{ $ag->tanggal->isoFormat('D MMMM Y') }}</span>
                            </div>
                            <h4 style="font-size:15px; font-weight:700; margin-bottom:6px; color:var(--text-primary);">{{ $ag->topik }}</h4>
                            <div style="font-size:12.5px; color:var(--text-secondary); margin-bottom:4px;">
                                <i class="bi bi-clock me-1"></i> <strong>Waktu:</strong> {{ substr($ag->jam_mulai, 0, 5) }} - {{ substr($ag->jam_selesai, 0, 5) }} WIB
                            </div>
                            <div style="font-size:12.5px; color:var(--text-secondary); margin-bottom:6px;">
                                <i class="bi bi-building me-1"></i> <strong>Lokasi:</strong> {{ $ag->ruangan->nama_ruangan ?? 'Ruang Inovindo' }}
                            </div>
                            <div style="font-size:12px; color:var(--text-primary); font-weight:600; margin-top:8px; padding-top:6px; border-top:1px dashed #fef08a;">
                                <i class="bi bi-person-fill me-1"></i> Pemateri: {{ $ag->pemateri }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="padding:20px; text-align:center; color:var(--text-secondary); font-size:13.5px;">
                    Tidak ada agenda briefing bersama / tatap muka mendesak dalam waktu dekat.
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
