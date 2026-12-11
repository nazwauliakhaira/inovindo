@extends('layouts.app')

@section('title', 'Presensi & Rekapan Bulanan Peserta')
@section('subtitle', 'Monitoring presensi real-time, audit GPS geofencing, serta hitungan otomatis keterlambatan per bulan')

@push('styles')
<style>
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .metric-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        padding: 20px 22px;
        box-shadow: var(--shadow);
        position: relative;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }

    .metric-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; height: 3.5px;
    }
    .metric-accent-emerald::before { background: linear-gradient(90deg, #166b51, #10b981); }
    .metric-accent-blue::before    { background: linear-gradient(90deg, #0284c7, #38bdf8); }
    .metric-accent-gold::before    { background: linear-gradient(90deg, #b45309, #f59e0b); }
    .metric-accent-danger::before  { background: linear-gradient(90deg, #dc2626, #ef4444); }

    .metric-val {
        font-family: 'Outfit', sans-serif;
        font-size: 30px;
        font-weight: 700;
        line-height: 1;
        margin-top: 6px;
        letter-spacing: -.02em;
    }

    .audit-map-frame {
        height: 340px;
        border-radius: var(--radius);
        border: 1.5px solid var(--line);
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        z-index: 1;
    }

    .quick-preset-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        transition: all .15s ease;
    }

    .quick-preset-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .quick-preset-btn.active {
        background: #166b51;
        color: #ffffff;
        border-color: #166b51;
    }

    .late-badge-warning {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fca5a5;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
    }

    .late-badge-safe {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #86efac;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
    }

    .progress-bar-wrap {
        width: 100%;
        height: 6px;
        background: #e2e8f0;
        border-radius: 3px;
        overflow: hidden;
        margin-top: 4px;
    }

    .progress-bar-fill {
        height: 100%;
        border-radius: 3px;
    }

    @media (max-width: 1024px) {
        .metric-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 640px) {
        .metric-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<!-- Header Action Bar -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <div>
        <h2 style="font-size:18px; margin:0;">Audit Presensi Real-Time & Keterlambatan</h2>
        <p style="font-size:12px; color:var(--text-muted); margin:0;">Pantau kehadiran real-time, toleransi jam masuk, dan geofencing GPS peserta magang.</p>
    </div>
    <div>
        <a href="{{ route('admin.pengaturan.jam.index') }}" class="btn btn-sm btn-ghost" style="border:1.5px solid var(--primary); color:var(--primary-dark); background:#fff;">
            <i class="bi bi-gear-fill me-1"></i> Edit Jam Masuk &amp; Operasional
        </a>
    </div>
</div>

<!-- Metrik Cepat (5 Card Interactive Links) -->
<div class="metric-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    
    <!-- Card 1: Total Rekaman Presensi -->
    <a href="{{ route('admin.absensi.index', array_merge(request()->query(), ['filter_card' => 'all'])) }}"
       class="metric-card metric-accent-blue"
       style="display:block; text-decoration:none; color:inherit; cursor:pointer; transition:all 0.2s ease; {{ ($filterCard === 'all' || !$filterCard) ? 'border:2px solid #0284c7; box-shadow:0 0 0 3px rgba(2,132,199,0.15);' : '' }}">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Total Rekaman Presensi</div>
            @if ($filterCard === 'all' || !$filterCard)
                <span class="iv-badge iv-badge-blue" style="font-size:10px; padding:2px 6px;"><i class="bi bi-check2-circle me-1"></i> Aktif</span>
            @endif
        </div>
        <div class="metric-val" style="color:#0284c7;">{{ $totalHadirHariIni }}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px; display:flex; justify-content:space-between; align-items:center;">
            <span>Periode: {{ $metricDateLabel }}</span>
            <span style="color:#0284c7; font-weight:600; font-size:11px;">Semua Data <i class="bi bi-arrow-up-right"></i></span>
        </div>
    </a>

    <!-- Card 2: Tepat Waktu -->
    <a href="{{ route('admin.absensi.index', array_merge(request()->query(), ['filter_card' => 'tepat'])) }}"
       class="metric-card metric-accent-emerald"
       style="display:block; text-decoration:none; color:inherit; cursor:pointer; transition:all 0.2s ease; {{ $filterCard === 'tepat' ? 'border:2px solid #10b981; box-shadow:0 0 0 3px rgba(16,185,129,0.2);' : '' }}">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Tepat Waktu (Hadir)</div>
            @if ($filterCard === 'tepat')
                <span class="iv-badge iv-badge-green" style="font-size:10px; padding:2px 6px;"><i class="bi bi-check2-circle me-1"></i> Aktif</span>
            @endif
        </div>
        <div class="metric-val" style="color:var(--jade);">{{ $totalTepatWaktu }}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px; display:flex; justify-content:space-between; align-items:center;">
            <span>Absen sebelum 09:05 WIB</span>
            <span style="color:var(--jade); font-weight:600; font-size:11px;">Filter Tepat <i class="bi bi-arrow-up-right"></i></span>
        </div>
    </a>

    <!-- Card 3: Terlambat -->
    <a href="{{ route('admin.absensi.index', array_merge(request()->query(), ['filter_card' => 'telat'])) }}"
       class="metric-card metric-accent-gold"
       style="display:block; text-decoration:none; color:inherit; cursor:pointer; transition:all 0.2s ease; {{ $filterCard === 'telat' ? 'border:2px solid #dc2626; box-shadow:0 0 0 3px rgba(220,38,38,0.2); background:#fef2f2;' : '' }}">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Terlambat (Telat)</div>
            @if ($filterCard === 'telat')
                <span class="iv-badge iv-badge-danger" style="font-size:10px; padding:2px 6px;"><i class="bi bi-check2-circle me-1"></i> Aktif</span>
            @endif
        </div>
        <div class="metric-val" style="color:var(--gold);">{{ $totalTelatHariIni }}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px; display:flex; justify-content:space-between; align-items:center;">
            <span>Kedisiplinan (> 09:05 WIB)</span>
            <span style="color:var(--gold); font-weight:600; font-size:11px;">Filter Telat <i class="bi bi-arrow-up-right"></i></span>
        </div>
    </a>

    <!-- Card 4: Pulang Cepat / Izin -->
    <a href="{{ route('admin.absensi.index', array_merge(request()->query(), ['filter_card' => 'pulang_cepat'])) }}"
       class="metric-card metric-accent-gold"
       style="display:block; text-decoration:none; color:inherit; cursor:pointer; background:#fffbe8; border-color:#fde68a; transition:all 0.2s ease; {{ $filterCard === 'pulang_cepat' ? 'border:2px solid #d97706; box-shadow:0 0 0 3px rgba(217,119,6,0.25);' : '' }}">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12.5px; color:#b45309; font-weight:600;">Pulang Cepat / Izin</div>
            @if ($filterCard === 'pulang_cepat')
                <span class="iv-badge iv-badge-warn" style="font-size:10px; padding:2px 6px;"><i class="bi bi-check2-circle me-1"></i> Aktif</span>
            @endif
        </div>
        <div class="metric-val" style="color:#d97706;">{{ $totalPulangCepat ?? 0 }}</div>
        <div style="font-size:11.5px; color:#92400e; margin-top:6px; display:flex; justify-content:space-between; align-items:center;">
            <span>Absen pulang < 17:00 WIB</span>
            <span style="color:#d97706; font-weight:600; font-size:11px;">Filter Pulang Cepat <i class="bi bi-arrow-up-right"></i></span>
        </div>
    </a>

    <!-- Card 5: Di Luar Radius GPS -->
    <a href="{{ route('admin.absensi.index', array_merge(request()->query(), ['filter_card' => 'luar_radius'])) }}"
       class="metric-card metric-accent-danger"
       style="display:block; text-decoration:none; color:inherit; cursor:pointer; transition:all 0.2s ease; {{ $filterCard === 'luar_radius' ? 'border:2px solid #dc2626; box-shadow:0 0 0 3px rgba(220,38,38,0.25); background:#fef2f2;' : '' }}">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Di Luar Radius GPS</div>
            @if ($filterCard === 'luar_radius')
                <span class="iv-badge iv-badge-danger" style="font-size:10px; padding:2px 6px;"><i class="bi bi-check2-circle me-1"></i> Aktif</span>
            @endif
        </div>
        <div class="metric-val" style="color:var(--danger);">{{ $totalLuarRadius }}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px; display:flex; justify-content:space-between; align-items:center;">
            <span>Jarak check-in > 150m</span>
            <span style="color:var(--danger); font-weight:600; font-size:11px;">Filter Luar Radius <i class="bi bi-arrow-up-right"></i></span>
        </div>
    </a>
</div>

<!-- Banner Indikator Filter Card Aktif -->
@if (!empty($filterCard) && $filterCard !== 'all')
    <div style="background:#f8fafc; border:1.5px solid #cbd5e1; border-radius:var(--radius); padding:12px 18px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; box-shadow:0 2px 8px rgba(0,0,0,0.04);" id="activeCardBanner">
        <div style="display:flex; align-items:center; gap:10px;">
            <i class="bi bi-funnel-fill text-primary" style="font-size:20px;"></i>
            <div>
                <strong style="font-size:13.5px; color:#0f172a;">Menampilkan Filter Card: </strong>
                @if ($filterCard === 'tepat')
                    <span class="iv-badge iv-badge-green" style="font-size:12px; font-weight:700;"><i class="bi bi-check-circle-fill text-success me-1"></i> Hadir Tepat Waktu ({{ $riwayat->total() }} Data Terfilter)</span>
                @elseif ($filterCard === 'telat')
                    <span class="iv-badge iv-badge-danger" style="font-size:12px; font-weight:700;"><i class="bi bi-exclamation-circle-fill text-danger me-1"></i> Terlambat / Telat ({{ $riwayat->total() }} Data Terfilter)</span>
                @elseif ($filterCard === 'pulang_cepat')
                    <span class="iv-badge iv-badge-warn" style="font-size:12px; font-weight:700;"><i class="bi bi-clock-history text-warning me-1"></i> Pulang Cepat / Izin (<17:00 WIB) ({{ $riwayat->total() }} Data Terfilter)</span>
                @elseif ($filterCard === 'luar_radius')
                    <span class="iv-badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-size:12px; font-weight:700;"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Di Luar Radius GPS (>150m) ({{ $riwayat->total() }} Data Terfilter)</span>
                @endif
            </div>
        </div>
        <a href="{{ route('admin.absensi.index', request()->except('filter_card')) }}" class="btn btn-sm btn-ghost" style="font-size:12px; border:1px solid #cbd5e1; background:#fff;">
            <i class="bi bi-x-circle me-1"></i> Reset Filter Card (Tampilkan Semua)
        </a>
    </div>
@endif

<!-- Card Filter Periode Bulanan & Tahun -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-head" style="margin-bottom: 14px;">
        <div>
            <h2><i class="bi bi-search text-primary me-2"></i>Filter Rekapan Periode Presensi</h2>
            <p style="font-size:12px; color:var(--muted); margin-top:2px;">Pilih bulan, tahun, atau tanggal untuk menampilkan rekapan keterlambatan dan audit presensi</p>
        </div>
        <a href="{{ route('admin.report.attendance', request()->query()) }}" class="btn btn-sm">
            <i class="bi bi-download me-1"></i> Ekspor CSV Periode Ini
        </a>
    </div>

    <!-- Tombol Filter Cepat (Presets) -->
    <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px; padding-bottom:14px; border-bottom:1px solid var(--line);">
        <span style="font-size:12px; font-weight:600; color:var(--muted); align-self:center; margin-right:4px;">Pilihan Cepat:</span>
        <a href="{{ route('admin.absensi.index', ['tanggal' => date('Y-m-d')]) }}" class="quick-preset-btn {{ ($selectedTanggal == date('Y-m-d')) ? 'active' : '' }}">
            <i class="bi bi-lightning-charge-fill me-1"></i> Hari Ini ({{ date('d M Y') }})
        </a>
        <a href="{{ route('admin.absensi.index', ['bulan' => '10', 'tahun' => '2026']) }}" class="quick-preset-btn {{ ($selectedBulan == '10' && $selectedTahun == '2026' && !$selectedTanggal) ? 'active' : '' }}">
            <i class="bi bi-pin-angle-fill me-1"></i> Bulan Ini (Oktober 2026)
        </a>
        <a href="{{ route('admin.absensi.index', ['bulan' => '09', 'tahun' => '2026']) }}" class="quick-preset-btn {{ ($selectedBulan == '09' && $selectedTahun == '2026') ? 'active' : '' }}">
            <i class="bi bi-pin-angle-fill me-1"></i> Bulan September 2026
        </a>
        <a href="{{ route('admin.absensi.index', ['bulan' => 'all']) }}" class="quick-preset-btn {{ ($selectedBulan == 'all') ? 'active' : '' }}">
            <i class="bi bi-globe me-1"></i> Semua Rekaman
        </a>
    </div>

    <!-- Form Filter Utama -->
    <form method="GET" action="{{ route('admin.absensi.index') }}" style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;">
        <div style="width:160px;">
            <label style="font-size:12px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Pilih Bulan</label>
            <select name="bulan" class="iv-input">
                <option value="all" {{ $selectedBulan == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                @foreach ($daftarBulan as $key => $val)
                    <option value="{{ $key }}" {{ $selectedBulan == $key ? 'selected' : '' }}>
                        {{ $val }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="width:110px;">
            <label style="font-size:12px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Pilih Tahun</label>
            <select name="tahun" class="iv-input">
                @foreach (['2024', '2025', '2026', '2027'] as $yr)
                    <option value="{{ $yr }}" {{ $selectedTahun == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>

        <div style="width:160px;">
            <label style="font-size:12px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Tanggal Spesifik</label>
            <input type="date" name="tanggal" value="{{ $selectedTanggal }}" class="iv-input">
        </div>

        <div style="width:180px;">
            <label style="font-size:12px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Ruangan / Lokasi</label>
            <select name="ruangan_id" class="iv-input">
                <option value="">Semua Ruangan</option>
                @foreach ($ruangans as $r)
                    <option value="{{ $r->id }}" {{ $selectedRuangan == $r->id ? 'selected' : '' }}>
                        {{ $r->nama_ruangan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="flex:1; min-width:160px;">
            <label style="font-size:12px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Cari Peserta / Kampus</label>
            <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Ketik nama atau kampus..." class="iv-input">
        </div>

        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn btn-sm" style="padding:10px 16px;"><i class="bi bi-search me-1"></i> Filter</button>
            <a href="{{ route('admin.absensi.index') }}" class="btn btn-sm btn-ghost" style="padding:10px 14px;"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</a>
        </div>
    </form>
</div>

<!-- SECTION 2: PETA SEBARAN GPS & LOG DETAIL PRESENSI -->
<div class="card" style="margin-bottom:24px;">
    <div class="card-head">
        <div>
            <h2><i class="bi bi-map-fill text-primary me-2"></i>Peta Sebaran Titik Presensi GPS</h2>
            <p class="lead" style="font-size:12.5px; margin-top:2px;">Visualisasi lokasi real GPS peserta saat melakukan presensi pada periode <strong>{{ $metricDateLabel }}</strong> ({{ $mapLocations->count() }} titik lokasi terpetakan).</p>
        </div>
    </div>

    <div id="auditMap" class="audit-map-frame"></div>
</div>

<div class="card">
    <div class="card-head">
        <div>
            <h2><i class="bi bi-card-checklist text-primary me-2"></i>Log Detail Audit Presensi</h2>
            <p style="font-size:12px; color:var(--muted); margin-top:2px;">Data rincian jam check-in & check-out terverifikasi geolocation untuk <strong>{{ $metricDateLabel }}</strong></p>
        </div>
        <span class="tag">{{ $riwayat->total() }} Rekaman</span>
    </div>

    @if ($riwayat->isEmpty())
        <div class="empty">
            <strong>Tidak Ada Log Detail Presensi</strong>
            Coba sesuaikan filter pencarian atau periode tanggal.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Peserta Magang</th>
                        <th>Ruangan Tujuan</th>
                        <th>Tanggal & Waktu</th>
                        <th>Koordinat GPS</th>
                        <th>Jarak Radius</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $a)
                        @php
                            $userFoto = $a->peserta->foto ?? null;
                            $fotoUrl = !empty($userFoto) ? (\Illuminate\Support\Str::startsWith($userFoto, ['http://', 'https://']) ? $userFoto : asset($userFoto)) : null;
                        @endphp
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="{{ $a->peserta->nama ?? 'Peserta' }}" style="width:32px; height:32px; border-radius:50%; object-fit:cover; border:1.5px solid var(--jade); flex:none;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='grid';">
                                        <div style="width:32px; height:32px; border-radius:50%; background:var(--jade-light); color:var(--jade); display:none; place-items:center; font-family:'Outfit',sans-serif; font-size:13px; font-weight:700; flex:none;">
                                            {{ strtoupper(substr($a->peserta->nama ?? 'P', 0, 1)) }}
                                        </div>
                                    @else
                                        <div style="width:32px; height:32px; border-radius:50%; background:var(--jade-light); color:var(--jade); display:grid; place-items:center; font-family:'Outfit',sans-serif; font-size:13px; font-weight:700; flex:none;">
                                            {{ strtoupper(substr($a->peserta->nama ?? 'P', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $a->peserta->nama ?? 'Peserta' }}</strong>
                                        <div style="font-size:11.5px; color:var(--muted);">{{ $a->peserta->institusi ?? '-' }} · {{ $a->peserta->program ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong>{{ $a->ruangan->nama_ruangan ?? $a->lokasi ?? '-' }}</strong>
                            </td>
                            <td>
                                <div>{{ $a->tanggal ? $a->tanggal->format('d M Y') : '-' }}</div>
                                <div style="font-size:11.5px; color:var(--muted); font-variant-numeric:tabular-nums;">
                                    Masuk: <strong>{{ $a->jam_masuk ? substr($a->jam_masuk, 0, 5) : '-' }}</strong> | Pulang: <strong>{{ $a->jam_keluar ? substr($a->jam_keluar, 0, 5) : '—' }}</strong>
                                </div>
                                @if ($a->is_pulang_cepat || $a->alasan_pulang_cepat)
                                    <div style="font-size:10.5px; color:#b45309; font-weight:700; margin-top:2px;">
                                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Pulang Cepat ({{ substr($a->jam_keluar, 0, 5) }} WIB)
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($a->latitude && $a->longitude)
                                    <a href="https://www.google.com/maps?q={{ $a->latitude }},{{ $a->longitude }}" target="_blank" class="iv-badge iv-badge-blue" title="Buka di Google Maps">
                                        <i class="bi bi-geo-alt-fill me-1"></i> {{ number_format($a->latitude, 4) }}, {{ number_format($a->longitude, 4) }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                @else
                                    <span style="color:var(--muted); font-size:12px;">Tidak terlacak</span>
                                @endif
                            </td>
                            <td>
                                @if ($a->jarak_meter !== null)
                                    <span class="iv-badge {{ $a->isWithinRadius() ? 'iv-badge-green' : 'iv-badge-warn' }}">
                                        {{ round($a->jarak_meter) }} m
                                    </span>
                                    <div style="font-size:10.5px; color:var(--muted); margin-top:2px;">
                                        {{ $a->isWithinRadius() ? 'Dalam radius' : 'Di luar radius izin' }}
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($a->status === 'hadir')
                                    <span class="iv-badge iv-badge-green">Tepat Waktu</span>
                                @elseif ($a->status === 'telat')
                                    <span class="iv-badge" style="background:#fee2e2; color:#ef4444; border:1px solid #fca5a5; font-weight:700;">Terlambat</span>
                                @elseif ($a->status === 'sakit')
                                    <span class="iv-badge iv-badge-warn">Sakit</span>
                                @elseif ($a->status === 'izin')
                                    <span class="iv-badge iv-badge-blue">Izin</span>
                                @else
                                    <span class="iv-badge iv-badge-warn">{{ ucfirst($a->status) }}</span>
                                @endif

                                @if ($a->lampiran)
                                    <div style="margin-top:4px;">
                                        <a href="{{ asset($a->lampiran) }}" target="_blank" style="font-size:11px; color:#0284c7; text-decoration:underline;"><i class="bi bi-paperclip me-1"></i> Lihat Lampiran</a>
                                    </div>
                                @endif

                                @if ($a->alasan_pulang_cepat)
                                    <div style="margin-top:6px; background:#fffbe8; border:1px solid #fde68a; padding:6px 10px; border-radius:8px; font-size:11.5px; color:#92400e; max-width:240px; text-align:left;">
                                        <strong><i class="bi bi-chat-quote me-1"></i> Alasan Pulang Cepat:</strong><br>"{{ $a->alasan_pulang_cepat }}"
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $riwayat->links() }}
        </div>
    @endif
</div>

@endsection

@push('scripts')
@php
    $ruanganJson = $ruangans->filter(fn($r) => $r->latitude && $r->longitude)->map(fn($r) => [
        'id' => $r->id,
        'nama' => $r->nama_ruangan,
        'lat' => (float)$r->latitude,
        'lng' => (float)$r->longitude,
        'radius' => (int)($r->radius_meter ?? 50),
        'kapasitas' => (int)($r->kapasitas ?? 0)
    ])->values();

    $locationJson = $mapLocations->filter(fn($item) => $item->latitude && $item->longitude)->map(fn($item) => [
        'id' => $item->id,
        'nama' => $item->peserta->nama ?? 'Peserta Magang',
        'institusi' => $item->peserta->institusi ?? '-',
        'ruangan' => $item->ruangan->nama_ruangan ?? $item->lokasi ?? '-',
        'lat' => (float)$item->latitude,
        'lng' => (float)$item->longitude,
        'tanggal' => $item->tanggal ? $item->tanggal->format('d M Y') : '-',
        'jam_masuk' => $item->jam_masuk ? substr($item->jam_masuk, 0, 5) : '-',
        'jarak' => round($item->jarak_meter ?? 0),
        'status' => $item->status,
        'is_luar' => ($item->jarak_meter > ($item->ruangan->radius_meter ?? 50)),
        'is_pulang_cepat' => (bool)$item->is_pulang_cepat,
        'alasan_pulang_cepat' => $item->alasan_pulang_cepat
    ])->values();
@endphp

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const defaultLat = -0.9471;
        const defaultLng = 100.4172;

        const map = L.map('auditMap').setView([defaultLat, defaultLng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Map size invalidation for smooth rendering
        setTimeout(function() {
            map.invalidateSize();
        }, 200);

        const markersGroup = L.featureGroup();

        const blueIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });

        const redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });

        const greenIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });

        const ruanganData = @json($ruanganJson);
        const locationData = @json($locationJson);
        const circleGroup = L.featureGroup();

        // Render Lingkaran & Marker Ruangan Kantor
        ruanganData.forEach(function(r) {
            const circle = L.circle([r.lat, r.lng], {
                color: '#166b51',
                fillColor: '#166b51',
                fillOpacity: 0.16,
                weight: 2,
                radius: r.radius || 50
            }).addTo(map);

            circleGroup.addLayer(circle);

            const roomMarker = L.marker([r.lat, r.lng], { icon: greenIcon })
                .addTo(map)
                .bindPopup("<div style='font-family:sans-serif; font-size:12.5px;'><b><i class='bi bi-building me-1'></i> Ruangan: " + r.nama + "</b><br>Kapasitas: " + r.kapasitas + " orang<br>Radius Geofence: <b>" + r.radius + " meter</b> (30–50m)</div>");

            markersGroup.addLayer(roomMarker);
        });

        // Render Marker Titik Lokasi Presensi Peserta
        locationData.forEach(function(loc) {
            const isRed = loc.is_luar || loc.status === 'telat';
            const iconToUse = isRed ? redIcon : blueIcon;

            const presensiMarker = L.marker([loc.lat, loc.lng], { icon: iconToUse }).addTo(map);

            let statusLabel = loc.status === 'hadir'
                ? '<span style="color:#10b981; font-weight:700;">Tepat Waktu</span>'
                : '<span style="color:#ef4444; font-weight:700;">Terlambat</span>';

            if (loc.is_luar) {
                statusLabel += '<br><span style="color:#ef4444; font-weight:700;"><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> Di Luar Radius Geofence</span>';
            }
            if (loc.is_pulang_cepat) {
                statusLabel += '<br><span style="color:#b45309; font-weight:700;"><i class="bi bi-clock-history text-warning me-1"></i> Pulang Cepat / Izin</span>';
            }

            let alasanBox = '';
            if (loc.alasan_pulang_cepat) {
                alasanBox = '<br><div style="margin-top:4px; font-size:11px; color:#92400e; background:#fffbe8; padding:4px 8px; border-radius:6px; border:1px solid #fde68a;"><b><i class="bi bi-chat-quote me-1"></i> Alasan Pulang Cepat:</b> "' + loc.alasan_pulang_cepat + '"</div>';
            }

            const popupContent = `
                <div style="font-family:'Outfit',sans-serif; font-size:12px; line-height:1.5;">
                    <strong style="font-size:13.5px; color:#166b51;"><i class="bi bi-person-circle me-1"></i> ${loc.nama}</strong><br>
                    <span style="color:#64748b;">${loc.institusi}</span>
                    <hr style="margin:4px 0; border:none; border-top:1px solid #e2e8f0;">
                    <i class="bi bi-building me-1"></i> <b>Ruangan:</b> ${loc.ruangan}<br>
                    <i class="bi bi-calendar3 me-1"></i> <b>Tanggal:</b> ${loc.tanggal} (${loc.jam_masuk} WIB)<br>
                    <i class="bi bi-geo-alt-fill me-1"></i> <b>Jarak Radius:</b> ${loc.jarak} meter<br>
                    <i class="bi bi-tag-fill me-1"></i> <b>Status:</b> ${statusLabel}
                    ${alasanBox}
                </div>
            `;

            presensiMarker.bindPopup(popupContent);
            markersGroup.addLayer(presensiMarker);
        });

        if (locationData.length > 0 && markersGroup.getLayers().length > 0) {
            map.fitBounds(markersGroup.getBounds().pad(0.15));
        } else if (circleGroup.getLayers().length > 0) {
            map.fitBounds(circleGroup.getBounds().pad(0.25));
        }

        // Auto-scroll ke banner filter jika metric card diklik
        const activeBanner = document.getElementById('activeCardBanner');
        if (activeBanner && window.location.search.includes('filter_card=')) {
            setTimeout(function() {
                activeBanner.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 150);
        }
    });
</script>
@endpush