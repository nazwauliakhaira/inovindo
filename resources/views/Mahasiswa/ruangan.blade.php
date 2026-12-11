@extends('layouts.app')

@section('title', 'Ruangan & Booking Pemakaian')
@section('subtitle', 'Transparansi lokasi penempatan kerja, kapasitas ruangan, rekan magang seruangan & jadwal booking kantor')

@push('styles')
<style>
    .ruangan-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 24px;
        margin-bottom: 28px;
    }

    .room-hero-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #0f766e 100%);
        border-radius: var(--radius-lg);
        padding: 26px;
        color: #ffffff;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }

    .room-hero-card::after {
        content: '';
        position: absolute;
        bottom: -50px;
        right: -30px;
        width: 180px;
        height: 180px;
        background: rgba(13, 148, 136, 0.25);
        filter: blur(40px);
        border-radius: 50%;
        pointer-events: none;
    }

    .room-all-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .room-card-item {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        transition: all 0.25s ease;
    }

    .room-card-item:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .peserta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: #334155;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
    }

    @media (max-width: 990px) {
        .ruangan-grid { grid-template-columns: 1fr; }
        .room-all-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<div class="animate-fade-in-up">

    <!-- Section 1: Hero Penempatan Saya & Jadwal Booking Ruangan Saya -->
    <div class="ruangan-grid">

        <!-- Kiri: Penempatan Ruangan Saya -->
        <div class="room-hero-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px;">
                <div>
                    <span style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#5eead4; font-weight:800;">
                        📍 Penempatan Lokasi Kerja Saya
                    </span>
                    <h2 style="font-size:24px; font-weight:800; color:#ffffff; margin-top:4px;">
                        {{ $ruanganSaya ? $ruanganSaya->nama_ruangan : 'Belum Ditentukan Admin' }}
                    </h2>
                </div>
                @if ($ruanganSaya)
                    <span class="iv-badge iv-badge-green" style="font-weight:700; font-size:12px; padding:6px 14px;">
                        👥 {{ $ruanganSaya->pesertaMagangs->count() }} / {{ $ruanganSaya->kapasitas ?? 20 }} Orang
                    </span>
                @else
                    <span class="iv-badge iv-badge-warn" style="font-weight:700; font-size:12px; padding:6px 14px;">
                        ⏳ Menunggu Plotting
                    </span>
                @endif
            </div>

            @if ($ruanganSaya)
                <p style="font-size:13.5px; color:#cbd5e1; line-height:1.6; margin-bottom:18px;">
                    {{ $ruanganSaya->lokasi ?: 'PT Inovindo Digital & Media' }} &bull; {{ $ruanganSaya->deskripsi ?: 'Ruangan kerja operasional tim magang' }}
                </p>

                <div style="background:rgba(255,255,255,0.08); backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,0.15); border-radius:14px; padding:14px; margin-bottom:18px;">
                    <div style="font-size:12px; color:#94a3b8; font-weight:700; margin-bottom:6px;">📌 Fasilitas &amp; Radius Geofence:</div>
                    <div style="font-size:13px; color:#f1f5f9; display:flex; flex-wrap:wrap; gap:16px;">
                        <span>📶 {{ $ruanganSaya->fasilitas ?: 'AC, WiFi 100 Mbps, Workstation PC' }}</span>
                        <span>📍 Radius GPS: <strong>{{ $ruanganSaya->radius_meter ?: 50 }}m</strong></span>
                    </div>
                </div>

                <!-- Teman Seruangan -->
                <div>
                    <h4 style="font-size:13px; text-transform:uppercase; letter-spacing:0.5px; color:#5eead4; font-weight:800; margin-bottom:10px;">
                        👥 Rekan Magang di Ruangan Yang Sama ({{ $ruanganSaya->pesertaMagangs->count() }} Orang):
                    </h4>
                    
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        <span class="peserta-pill" style="background:#047857; color:#fff; border-color:#059669;">
                            👤 <strong>Anda ({{ auth()->user()->name }})</strong>
                        </span>

                        @forelse ($temanSeruangan as $teman)
                            <span class="peserta-pill" style="background:rgba(255,255,255,0.15); color:#ffffff; border-color:rgba(255,255,255,0.25);">
                                👤 {{ $teman->nama }} <small style="opacity:0.8;">({{ $teman->program }})</small>
                            </span>
                        @empty
                            <span style="font-size:12.5px; color:#94a3b8;">Belum ada peserta magang lain di ruangan ini.</span>
                        @endforelse
                    </div>
                </div>
            @else
                <div style="background:rgba(239,68,68,0.15); border:1px solid rgba(239,68,68,0.3); border-radius:12px; padding:16px; margin-top:10px; text-align:center;">
                    <p style="font-size:13px; color:#fca5a5;">
                        Admin belum mengatur plot penempatan ruangan untuk akun Anda.<br>
                        Anda dapat tetap melakukan presensi GPS di lokasi ruangan kantor yang relevan.
                    </p>
                </div>
            @endif
        </div>

        <!-- Kanan: Status & Jadwal Booking Ruangan Saya (Agar Tidak Bentrok) -->
        <div class="card">
            <div class="card-head">
                <div>
                    <h2>📅 Jadwal Booking &amp; Pemakaian Ruangan Saya</h2>
                    <p style="font-size:12px; color:var(--muted); margin-top:2px;">Kegiatan terjadwal di ruangan tempat Anda bekerja</p>
                </div>
                <span class="tag">Anti-Bentrok</span>
            </div>

            @if ($ruanganSaya && $bookingRuanganSaya->count() > 0)
                <div style="display:flex; flex-direction:column; gap:12px;">
                    @foreach ($bookingRuanganSaya as $b)
                        @php
                            $sk = $b->status_kegiatan;
                        @endphp
                        <div style="padding:12px 14px; border-radius:var(--radius-sm); border-left:4px solid {{ $sk === 'selesai' ? '#22c55e' : ($sk === 'berlangsung' ? '#ef4444' : '#0284c7') }}; background:{{ $sk === 'selesai' ? '#f0fdf4' : ($sk === 'berlangsung' ? '#fef2f2' : '#f0f9ff') }}; border:1px solid {{ $sk === 'selesai' ? '#bbf7d0' : ($sk === 'berlangsung' ? '#fecaca' : '#bae6fd') }};">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                                <strong style="font-size:13.5px; color:var(--dark-bg);">{{ $b->judul_kegiatan }}</strong>
                                @if ($sk === 'selesai')
                                    <span class="iv-badge iv-badge-green" style="font-size:10px; background:#dcfce7; color:#15803d; border-color:#86efac; font-weight:700;">✓ Selesai (Acara Berakhir)</span>
                                @elseif ($sk === 'berlangsung')
                                    <span class="iv-badge iv-badge-danger" style="font-size:10px;">🔴 Sedang Berlangsung</span>
                                @elseif ($sk === 'hari_ini')
                                    <span class="iv-badge iv-badge-warn" style="font-size:10px;">⏰ Hari Ini</span>
                                @else
                                    <span class="iv-badge iv-badge-blue" style="font-size:10px;">{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</span>
                                @endif
                            </div>
                            <div style="font-size:12px; color:var(--text-muted); display:flex; gap:12px; flex-wrap:wrap;">
                                <span>⏰ Pukul: <strong>{{ substr($b->jam_mulai,0,5) }} - {{ substr($b->jam_selesai,0,5) }} WIB</strong></span>
                                <span>👤 PJ: {{ $b->penanggung_jawab ?: 'Admin Inovindo' }}</span>
                            </div>
                            @if ($b->keterangan)
                                <div style="font-size:12px; color:#475569; margin-top:4px;">
                                    📝 <em>{{ $b->keterangan }}</em>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @elseif ($ruanganSaya)
                <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:var(--radius-sm); padding:16px; text-align:center;">
                    <div style="font-size:24px; margin-bottom:4px;">✅</div>
                    <strong style="font-size:13.5px; color:#166534; display:block;">Ruangan Bebas Dari Booking</strong>
                    <p style="font-size:12.5px; color:#15803d; margin-top:2px;">
                        Tidak ada agenda booking / pemakaian khusus di <strong>{{ $ruanganSaya->nama_ruangan }}</strong> hari ini &amp; mendatang. Ruangan siap digunakan untuk aktivitas magang rutin.
                    </p>
                </div>
            @else
                <div class="empty">
                    Pilih atau koordinasikan ruangan dengan admin untuk melihat agenda pemakaian khusus.
                </div>
            @endif
        </div>

    </div>

    <!-- Section 2: Agenda Pemakaian Seluruh Ruangan Kantor (Mencegah Bentrok Dengan Peserta Lain) -->
    <div class="card" style="margin-bottom:28px;">
        <div class="card-head">
            <div>
                <h2>📢 Agenda Booking Seluruh Ruangan Kantor Inovindo</h2>
                <p style="font-size:12.5px; color:var(--muted); margin-top:2px;">Pantau jadwal pemakaian ruangan meeting, evaluasi, dan presentasi agar tidak bentrok dengan tim lain</p>
            </div>
            <span class="tag gold">Semua Ruangan</span>
        </div>

        @if ($jadwals->isEmpty())
            <div class="empty">
                <strong>Belum Ada Jadwal Booking Ruangan Mendatang</strong>
                Semua ruangan kantor tersedia secara normal untuk aktivitas operasional magang.
            </div>
        @else
            <div class="iv-table-wrap">
                <table class="iv-table">
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th>Nama Kegiatan / Keperluan</th>
                            <th>Tanggal &amp; Jam</th>
                            <th>Penanggung Jawab</th>
                            <th>Keterangan Agenda</th>
                            <th>Status Pemakaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwals as $j)
                            @php
                                $isMyRoom = $ruanganSaya && ($j->ruangan_id == $ruanganSaya->id);
                                $skJ = $j->status_kegiatan;
                            @endphp
                            <tr style="{{ $skJ === 'selesai' ? 'background:#f0fdf4;' : ($isMyRoom ? 'background:#fdffe8;' : '') }}">
                                <td>
                                    <strong>{{ $j->ruangan->nama_ruangan ?? 'Ruangan' }}</strong>
                                    @if ($isMyRoom)
                                        <span class="iv-badge iv-badge-green" style="font-size:10px; margin-left:4px;">Ruangan Saya</span>
                                    @endif
                                </td>
                                <td>
                                    <strong style="color:var(--dark-bg);">{{ $j->judul_kegiatan }}</strong>
                                </td>
                                <td>
                                    <div><strong>{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</strong></div>
                                    <div style="font-size:12px; color:var(--muted);">
                                        {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB
                                    </div>
                                </td>
                                <td>{{ $j->penanggung_jawab ?: 'Admin' }}</td>
                                <td style="max-width:240px; font-size:12.5px;">{{ $j->keterangan ?: '-' }}</td>
                                <td>
                                    @if ($skJ === 'selesai')
                                        <span class="iv-badge iv-badge-green" style="background:#dcfce7; color:#15803d; border-color:#86efac; font-weight:700;">
                                            ✓ Selesai (Acara Berakhir)
                                        </span>
                                    @elseif ($skJ === 'berlangsung')
                                        <span class="iv-badge iv-badge-danger" style="font-weight:700;">
                                            🔴 Sedang Berlangsung
                                        </span>
                                    @elseif ($skJ === 'hari_ini')
                                        <span class="iv-badge iv-badge-warn" style="font-weight:700;">
                                            ⏰ Hari Ini
                                        </span>
                                    @else
                                        <span class="iv-badge iv-badge-blue" style="font-weight:700;">
                                            🗓️ Terjadwal
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Section 3: Data Master Ruangan & Penempatan Seluruh Peserta Magang -->
    <div class="card">
        <div class="card-head">
            <div>
                <h2>🏢 Pemetaan Ruangan &amp; Distribusi Peserta Magang</h2>
                <p style="font-size:12.5px; color:var(--muted); margin-top:2px;">Daftar seluruh lokasi ruangan kantor dan daftar peserta magang yang bertugas di masing-masing ruangan</p>
            </div>
            <span class="tag">{{ $ruangans->count() }} Ruangan Registered</span>
        </div>

        <div class="room-all-grid">
            @foreach ($ruangans as $r)
                @php
                    $isMyAssigned = $ruanganSaya && ($r->id == $ruanganSaya->id);
                @endphp
                <div class="room-card-item" style="{{ $isMyAssigned ? 'border:2px solid var(--primary); background:#f0fdf4;' : '' }}">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">
                        <div>
                            <h3 style="font-size:16px; font-weight:800; color:var(--dark-bg);">
                                {{ $r->nama_ruangan }}
                                @if ($isMyAssigned)
                                    <span class="iv-badge iv-badge-green" style="font-size:10px;">★ Ruangan Anda</span>
                                @endif
                            </h3>
                            <div style="font-size:12px; color:var(--muted); margin-top:2px;">
                                📍 {{ $r->lokasi ?: 'PT Inovindo Digital & Media' }}
                            </div>
                        </div>
                        <span class="iv-badge iv-badge-blue" style="font-weight:700;">
                            {{ $r->peserta_magangs_count }} / {{ $r->kapasitas ?: 20 }} Orang
                        </span>
                    </div>

                    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:12px; line-height:1.5;">
                        {{ $r->deskripsi ?: 'Ruangan kerja divisi Inovindo Academy.' }}
                    </p>

                    <div style="border-top:1px dashed var(--line); padding-top:10px; margin-top:10px;">
                        <div style="font-size:11.5px; font-weight:700; color:var(--text-main); margin-bottom:8px;">
                            👥 Peserta Ditempatkan ({{ $r->pesertaMagangs->count() }} Peserta):
                        </div>

                        <div style="display:flex; flex-wrap:wrap; gap:6px;">
                            @forelse ($r->pesertaMagangs as $pm)
                                <span class="peserta-pill">
                                    👤 {{ $pm->nama }} <small style="color:var(--muted);">({{ $pm->program }})</small>
                                </span>
                            @empty
                                <span style="font-size:12px; color:var(--muted); font-style:italic;">Belum ada peserta di ruangan ini.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>

@endsection
