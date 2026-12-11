@extends('layouts.app')

@section('title', 'Leaderboard Absensi & Kedisiplinan')
@section('subtitle', 'Papan peringkat transparansi kedisiplinan dan konsistensi presensi peserta magang')

@push('styles')
<style>
    .podium-container {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 20px;
        margin-bottom: 32px;
        padding: 24px 16px 12px;
    }

    .podium-item {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius-xl);
        text-align: center;
        padding: 26px 20px 22px;
        box-shadow: var(--shadow);
        width: 230px;
        position: relative;
        transition: all .25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .podium-item:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .podium-1st {
        border-color: #f59e0b;
        background: linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);
        order: 2;
        padding-top: 36px;
        transform: scale(1.06);
        box-shadow: 0 12px 30px -5px rgba(245, 158, 11, 0.2);
    }
    .podium-1st:hover {
        transform: scale(1.06) translateY(-5px);
    }

    .podium-2nd {
        border-color: #cbd5e1;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        order: 1;
    }

    .podium-3rd {
        border-color: #fdba74;
        background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
        order: 3;
    }

    .podium-avatar {
        width: 66px;
        height: 66px;
        border-radius: 50%;
        margin: 0 auto 12px;
        background: var(--ink);
        color: #fff;
        display: grid;
        place-items: center;
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0,0,0,.1);
    }

    .podium-1st .podium-avatar {
        width: 80px;
        height: 80px;
        font-size: 30px;
        background: linear-gradient(135deg, #166b51, #071914);
        border: 3.5px solid #f59e0b;
        box-shadow: 0 0 16px rgba(245, 158, 11, 0.35);
    }

    .podium-2nd .podium-avatar {
        border: 3px solid #94a3b8;
    }

    .podium-3rd .podium-avatar {
        border: 3px solid #d97706;
    }

    .podium-badge {
        position: absolute;
        top: -16px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 28px;
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.15));
    }

    .my-card-banner {
        background: linear-gradient(135deg, #071712 0%, #166b51 100%);
        color: #fff;
        border-radius: var(--radius-lg);
        padding: 22px 28px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 8px 24px -4px rgba(22, 107, 81, 0.25);
    }

    .rule-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 8px;
        background: #f8faf8;
        border: 1px solid var(--line);
        font-size: 12px;
        color: var(--muted);
    }

    @media (max-width: 800px) {
        .podium-container { flex-direction: column; align-items: center; }
        .podium-1st { order: 1; transform: none; width: 100%; max-width: 280px; }
        .podium-2nd { order: 2; width: 100%; max-width: 280px; }
        .podium-3rd { order: 3; width: 100%; max-width: 280px; }
        .my-card-banner { flex-direction: column; text-align: center; gap: 14px; }
    }
</style>
@endpush

@section('content')

<!-- Banner Posisi Anda (Khusus Mahasiswa) -->
@if ($myRankData && auth()->user()->role === 'mahasiswa')
    <div class="my-card-banner">
        <div style="display:flex; align-items:center; gap:18px;">
            <div style="width:52px; height:52px; border-radius:50%; background:rgba(255,255,255,0.18); display:grid; place-items:center; font-family:'Outfit',sans-serif; font-size:24px; font-weight:700; border:1px solid rgba(255,255,255,0.25);">
                #{{ $myRankData['rank'] }}
            </div>
            <div>
                <h3 style="font-size:18px; color:#fff; margin-bottom:3px;">Posisi Peringkat Kedisiplinan Anda</h3>
                <p style="color:#d5e8e0; font-size:13.5px; margin:0;">
                    Total Skor: <strong>{{ $myRankData['poin'] }} Poin</strong> · {{ $myRankData['hadir'] }} Hari Hadir · {{ $myRankData['tepat_waktu'] }} Hari Tepat Waktu
                </p>
            </div>
        </div>
        <div>
            @if ($myRankData['rank'] <= 3)
                <span class="iv-badge" style="background:#fef08a; color:#854d0e; font-size:13px; padding:7px 16px;">🏆 Posisi Podium Unggulan</span>
            @elseif ($myRankData['rank'] <= 10)
                <span class="iv-badge" style="background:#dcfce7; color:#166534; font-size:13px; padding:7px 16px;">⭐ Top 10 Kedisiplinan</span>
            @else
                <span class="iv-badge" style="background:rgba(255,255,255,0.2); color:#fff; font-size:13px; padding:7px 16px;">Terus Tingkatkan Presensi!</span>
            @endif
        </div>
    </div>
@endif

<!-- Tab Filter Periode & Program + Rule Poin -->
<div class="card" style="margin-bottom:24px; padding:18px 24px;">
    <form method="GET" action="{{ url()->current() }}" style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:16px;">
        <!-- Filter Periode (Proposal Bab 4.3: Mingguan, Bulanan, Keseluruhan) -->
        <div style="display:flex; gap:8px;">
            <button type="submit" name="periode" value="minggu_ini" class="iv-tab-btn {{ $filterPeriode === 'minggu_ini' ? 'active' : '' }}">
                📅 Minggu Ini
            </button>
            <button type="submit" name="periode" value="bulan_ini" class="iv-tab-btn {{ $filterPeriode === 'bulan_ini' ? 'active' : '' }}">
                🗓️ Bulan Ini
            </button>
            <button type="submit" name="periode" value="semua" class="iv-tab-btn {{ $filterPeriode === 'semua' ? 'active' : '' }}">
                🌐 Keseluruhan Periode
            </button>
        </div>

        <!-- Filter Divisi / Program -->
        <div style="display:flex; align-items:center; gap:10px;">
            <label style="font-size:13px; color:var(--muted); font-weight:600;">Divisi:</label>
            <select name="program" class="iv-input" style="width:auto; padding:7px 12px; font-size:13px;" onchange="this.form.submit()">
                <option value="semua" {{ $filterProgram === 'semua' ? 'selected' : '' }}>Semua Divisi Magang</option>
                @foreach ($programs as $prog)
                    <option value="{{ $prog }}" {{ $filterProgram === $prog ? 'selected' : '' }}>{{ $prog }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div style="margin-top:14px; padding-top:12px; border-top:1px solid var(--line); display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
        <span style="font-size:12px; font-weight:700; color:var(--ink);">Aturan Poin Kedisiplinan:</span>
        <span class="rule-chip"><b style="color:var(--jade);">+15 Poin</b> Presensi Tepat Waktu (≤ 09:05 WIB)</span>
        <span class="rule-chip"><b style="color:#0284c7;">-25 Poin</b> Presensi Terlambat</span>
        <span class="rule-chip"><b style="color:var(--gold);">0 Poin</b> Pengajuan Sakit / Izin</span>
    </div>
</div>

<!-- Podium 3 Besar -->
@if ($top3->count() >= 3)
    <div class="podium-container">
        <!-- Juara 2 (Perak) -->
        @if (isset($top3[1]))
            <div class="podium-item podium-2nd">
                <div class="podium-badge">🥈</div>
                <div class="podium-avatar">{{ strtoupper(substr($top3[1]['nama'], 0, 1)) }}</div>
                <h3 style="font-size:15.5px; margin-bottom:3px; color:var(--ink);">{{ $top3[1]['nama'] }}</h3>
                <div style="font-size:12px; color:var(--muted); margin-bottom:10px;">{{ $top3[1]['institusi'] }}</div>
                <div style="font-family:'Outfit',sans-serif; font-size:24px; font-weight:700; color:var(--ink); line-height:1;">
                    {{ $top3[1]['poin'] }} <span style="font-size:13px; font-weight:500; color:var(--muted);">pts</span>
                </div>
                <span class="iv-badge iv-badge-blue" style="margin-top:8px;">Medali Perak</span>
            </div>
        @endif

        <!-- Juara 1 (Emas) -->
        @if (isset($top3[0]))
            <div class="podium-item podium-1st">
                <div class="podium-badge">👑</div>
                <div class="podium-avatar">{{ strtoupper(substr($top3[0]['nama'], 0, 1)) }}</div>
                <h3 style="font-size:17px; margin-bottom:3px; color:var(--ink);">{{ $top3[0]['nama'] }}</h3>
                <div style="font-size:12px; color:var(--muted); margin-bottom:10px;">{{ $top3[0]['institusi'] }}</div>
                <div style="font-family:'Outfit',sans-serif; font-size:28px; font-weight:800; color:#d97706; line-height:1;">
                    {{ $top3[0]['poin'] }} <span style="font-size:14px; font-weight:500; color:var(--muted);">pts</span>
                </div>
                <span class="iv-badge" style="background:#fef3c7; color:#92400e; margin-top:8px; font-weight:700;">🥇 Juara 1 Emas</span>
            </div>
        @endif

        <!-- Juara 3 (Perunggu) -->
        @if (isset($top3[2]))
            <div class="podium-item podium-3rd">
                <div class="podium-badge">🥉</div>
                <div class="podium-avatar">{{ strtoupper(substr($top3[2]['nama'], 0, 1)) }}</div>
                <h3 style="font-size:15.5px; margin-bottom:3px; color:var(--ink);">{{ $top3[2]['nama'] }}</h3>
                <div style="font-size:12px; color:var(--muted); margin-bottom:10px;">{{ $top3[2]['institusi'] }}</div>
                <div style="font-family:'Outfit',sans-serif; font-size:24px; font-weight:700; color:var(--ink); line-height:1;">
                    {{ $top3[2]['poin'] }} <span style="font-size:13px; font-weight:500; color:var(--muted);">pts</span>
                </div>
                <span class="iv-badge iv-badge-warn" style="margin-top:8px;">Medali Perunggu</span>
            </div>
        @endif
    </div>
@endif

<!-- Tabel Top 10 Papan Peringkat -->
<div class="card">
    <div class="card-head">
        <div>
            <h2>Top 10 Kedisiplinan Peserta Magang</h2>
        </div>
        <span class="tag gold">Top 10 · {{ $labelPeriode }}</span>
    </div>

    @if ($ranking->isEmpty())
        <div class="empty">
            <strong>Belum Ada Data Presensi Pada Periode Ini</strong>
            Presensi masuk peserta magang akan otomatis memperbarui leaderboard.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th style="width:70px; text-align:center;">Posisi</th>
                        <th>Nama Peserta Magang</th>
                        <th>Institusi / Divisi</th>
                        <th style="text-align:center;">Total Hadir</th>
                        <th style="text-align:center;">Tepat Waktu</th>
                        <th style="text-align:center;">Terlambat</th>
                        <th style="text-align:right;">Total Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ranking->take(10) as $r)
                        <tr class="{{ $r['is_me'] ? 'iv-me' : '' }}">
                            <td style="text-align:center;">
                                @if ($r['rank'] === 1)
                                    <span class="iv-rank-medal">🥇</span>
                                @elseif ($r['rank'] === 2)
                                    <span class="iv-rank-medal">🥈</span>
                                @elseif ($r['rank'] === 3)
                                    <span class="iv-rank-medal">🥉</span>
                                @else
                                    <span style="font-family:'Outfit',sans-serif; font-weight:700; color:var(--muted); font-size:14px;">#{{ $r['rank'] }}</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:34px; height:34px; border-radius:50%; background:var(--ink); color:#fff; display:grid; place-items:center; font-family:'Outfit',sans-serif; font-size:13px; font-weight:700;">
                                        {{ strtoupper(substr($r['nama'], 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $r['nama'] }}</strong>
                                        @if ($r['is_me'])
                                            <span class="iv-badge iv-badge-green" style="font-size:11px; margin-left:4px;">Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $r['institusi'] ?? '-' }}</div>
                                <div style="font-size:11.5px; color:var(--muted);">{{ $r['program'] ?? '-' }}</div>
                            </td>
                            <td style="text-align:center;">
                                <span class="iv-badge iv-badge-green">{{ $r['hadir'] }} hari</span>
                            </td>
                            <td style="text-align:center;">
                                <span class="iv-badge iv-badge-blue">{{ $r['tepat_waktu'] }} hari</span>
                            </td>
                            <td style="text-align:center;">
                                @if ($r['telat'] > 0)
                                    <span class="iv-badge iv-badge-warn">{{ $r['telat'] }} hari</span>
                                @else
                                    <span style="color:var(--muted);">-</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <span style="font-family:'Outfit',sans-serif; font-size:18px; color:var(--jade); font-weight:700;">
                                    {{ $r['poin'] }}
                                </span>
                                <span style="font-size:12px; color:var(--muted);">pts</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
