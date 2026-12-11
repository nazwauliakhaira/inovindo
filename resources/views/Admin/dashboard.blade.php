@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan Data & Manajemen Peserta Magang')

@push('styles')
<style>
    .summary-grid-modern {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }

    .tiles-grid-modern {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }

    .tile-card-modern {
        background: var(--surface-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: var(--shadow-xs);
    }

    .tile-card-modern:hover {
        transform: translateY(-3px);
        border-color: var(--primary);
        box-shadow: var(--shadow-md);
    }

    .tile-card-modern .icon-badge {
        width: 42px;
        height: 42px;
        border-radius: var(--radius-md);
        background: var(--primary-light);
        color: var(--primary-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 8px;
    }

    .tile-card-modern h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .tile-card-modern p {
        font-size: 13px;
        color: var(--text-secondary);
        margin: 0;
    }

    .dual-col-modern {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    @media (max-width: 1024px) {
        .summary-grid-modern { grid-template-columns: repeat(2, 1fr); }
        .tiles-grid-modern { grid-template-columns: repeat(2, 1fr); }
        .dual-col-modern { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .summary-grid-modern, .tiles-grid-modern { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<div class="animate-fade-in-up">
    <!-- Stat Cards -->
    <div class="summary-grid-modern">
        <div class="stat-card-gradient stat-card-emerald">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Total Peserta Aktif</span>
                <span style="font-size:22px;">👥</span>
            </div>
            <div style="font-size:32px; font-weight:800; line-height:1.1;">
                {{ $aktifPeserta }} <span style="font-size:16px; opacity:0.8; font-weight:500;">/ {{ $totalPeserta }}</span>
            </div>
            <div style="font-size:12px; margin-top:8px; opacity:0.85;">Status Terdaftar Sistem</div>
        </div>

        <div class="stat-card-gradient stat-card-blue">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Presensi Hari Ini</span>
                <span style="font-size:22px;">📍</span>
            </div>
            <div style="font-size:32px; font-weight:800; line-height:1.1;">{{ $hadirHariIni }}</div>
            <div style="font-size:12px; margin-top:8px; opacity:0.85;">Kehadiran GPS Terverifikasi</div>
        </div>

        <div class="stat-card-gradient stat-card-purple">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Rata-rata Performa</span>
                <span style="font-size:22px;">📊</span>
            </div>
            <div style="font-size:32px; font-weight:800; line-height:1.1;">{{ $rataRataPerforma }}%</div>
            <div style="font-size:12px; margin-top:8px; opacity:0.85;">Skor Penilaian Keseluruhan</div>
        </div>

        <div class="stat-card-gradient stat-card-amber">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                <span style="font-size:13px; font-weight:600; opacity:0.9;">Laporan Briefing</span>
                <span style="font-size:22px;">🗓️</span>
            </div>
            <div style="font-size:32px; font-weight:800; line-height:1.1;">{{ $briefingHariIni }}</div>
            <div style="font-size:12px; margin-top:8px; opacity:0.85;">Agenda Pagi & Sore Hari Ini</div>
        </div>
    </div>

    <!-- Quick Access Modules -->
    <div style="margin-bottom:16px;">
        <h2 style="font-size:18px; font-weight:800; color:var(--text-primary);">Kelola Modul Administrator</h2>
    </div>

    <div class="tiles-grid-modern">
        <a href="{{ route('admin.performa.index') }}" class="tile-card-modern">
            <div class="icon-badge">📊</div>
            <h3>Evaluasi Performa</h3>
            <p>Tracking kinerja, penilaian bulanan, dan perbandingan skor peserta.</p>
        </a>

        <a href="{{ route('admin.absensi.index') }}" class="tile-card-modern">
            <div class="icon-badge">📍</div>
            <h3>Audit Absensi & GPS</h3>
            <p>Data kehadiran real-time, validasi koordinat lokasi, dan ekspor laporan.</p>
        </a>

        <a href="{{ route('admin.leaderboard.index') }}" class="tile-card-modern">
            <div class="icon-badge">🏆</div>
            <h3>Papan Peringkat (Leaderboard)</h3>
            <p>Peringkat kedisiplinan dan skor performa terbaik peserta.</p>
        </a>

        <a href="{{ route('admin.briefing.index') }}" class="tile-card-modern">
            <div class="icon-badge">🗓️</div>
            <h3>Briefing Pagi & Sore</h3>
            <p>Persetujuan agenda harian dan rekap pencapaian tugas harian.</p>
        </a>

        <a href="{{ route('admin.ruangan.index') }}" class="tile-card-modern">
            <div class="icon-badge">🏢</div>
            <h3>Ruangan & Geofencing</h3>
            <p>Atur titik koordinat lokasi kantor, radius presensi, dan fasilitas.</p>
        </a>

        <a href="{{ route('admin.peserta.index') }}" class="tile-card-modern">
            <div class="icon-badge">👥</div>
            <h3>Data Peserta Magang</h3>
            <p>Kelola data profil, periode magang, dan dokumen peserta.</p>
        </a>
    </div>

    <!-- Logs and Top Performers -->
    <div class="dual-col-modern">
        <div class="card-modern">
            <div class="card-modern-header">
                <h3 class="card-modern-title">📍 Log Presensi Terkini</h3>
                <a href="{{ route('admin.absensi.index') }}" class="btn-inovindo btn-secondary-light" style="padding: 4px 12px; font-size: 12px;">Lihat Semua</a>
            </div>
            <div class="card-modern-body" style="padding:0;">
                @if ($absensiHariIni->isEmpty())
                    <div style="text-align:center; padding:32px; color:var(--text-secondary); font-size:14px;">
                        Belum ada log presensi masuk hari ini.
                    </div>
                @else
                    <div class="iv-table-wrap" style="border:none;">
                        <table class="iv-table">
                            <thead>
                                <tr>
                                    <th>Peserta</th>
                                    <th>Ruangan / Lokasi</th>
                                    <th>Jam Masuk</th>
                                    <th>Jarak GPS</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($absensiHariIni->take(5) as $absen)
                                    <tr>
                                        <td>
                                            <strong style="color:var(--text-primary);">{{ $absen->peserta->nama ?? ($absen->peserta->user->name ?? 'Peserta') }}</strong>
                                            <div style="font-size:12px; color:var(--text-secondary);">{{ $absen->peserta->institusi ?? '-' }}</div>
                                        </td>
                                        <td>{{ $absen->ruangan->nama_ruangan ?? $absen->lokasi ?? '-' }}</td>
                                        <td><strong style="color:var(--primary-dark);">{{ $absen->jam_masuk ? substr($absen->jam_masuk, 0, 5) : '-' }}</strong></td>
                                        <td>
                                            @if ($absen->jarak_meter !== null)
                                                <span class="badge-modern {{ $absen->isWithinRadius() ? 'badge-success' : 'badge-warning' }}">
                                                    {{ round($absen->jarak_meter) }} m
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge-modern badge-success">{{ ucfirst($absen->status) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="card-modern">
            <div class="card-modern-header">
                <h3 class="card-modern-title">🏆 Top Performers</h3>
                <a href="{{ route('admin.performa.index') }}" class="btn-inovindo btn-secondary-light" style="padding: 4px 12px; font-size: 12px;">Detail</a>
            </div>
            <div class="card-modern-body">
                @if ($topPerformers->isEmpty())
                    <div style="text-align:center; padding:24px; color:var(--text-secondary); font-size:14px;">
                        Data peringkat belum tersedia.
                    </div>
                @else
                    <div style="display:flex; flex-direction:column; gap:14px;">
                        @foreach ($topPerformers as $idx => $p)
                            <div style="padding:14px; border-radius:var(--radius-md); border:1px solid var(--border-color); display:flex; align-items:center; justify-content:space-between; background:var(--surface-bg);">
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <div style="width:28px; height:28px; border-radius:50%; background:var(--primary-light); color:var(--primary-dark); display:grid; place-items:center; font-weight:800; font-size:12px;">
                                        #{{ $idx + 1 }}
                                    </div>
                                    <div>
                                        <b style="font-size:14px; color:var(--text-primary);">{{ $p->peserta->nama ?? 'Peserta' }}</b>
                                        <div style="font-size:12px; color:var(--text-secondary);">{{ $p->peserta->institusi ?? '-' }}</div>
                                    </div>
                                </div>
                                <div style="font-size:16px; font-weight:800; color:var(--primary-dark);">
                                    {{ $p->skor_total }}%
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
