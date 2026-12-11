@extends('layouts.app')

@section('title', 'Presensi & Titik Lokasi GPS')
@section('subtitle', 'Pencatatan kehadiran berbasis verifikasi koordinat GPS dan pengajuan Sakit / Izin')

@push('styles')
<style>
    .presensi-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 24px;
        align-items: start;
    }

    .live-clock-card {
        background: linear-gradient(135deg, #071712 0%, #0d2e24 100%);
        color: #fff;
        border-radius: var(--radius);
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 14px rgba(7, 25, 20, 0.15);
    }

    .live-clock-time {
        font-family: "Outfit", sans-serif;
        font-size: 26px;
        font-weight: 700;
        letter-spacing: -.02em;
        color: #ffffff;
    }

    .rules-banner {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius);
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .rules-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 8px;
    }

    .rule-box {
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.4;
    }

    .rule-box-green { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .rule-box-red   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

    .map-frame {
        height: 280px;
        border-radius: var(--radius);
        border: 1.5px solid var(--line);
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        z-index: 1;
    }

    .tab-nav {
        display: flex;
        gap: 8px;
        margin-bottom: 18px;
        border-bottom: 2px solid var(--line);
        padding-bottom: 4px;
    }

    .tab-btn {
        padding: 8px 16px;
        border: none;
        background: none;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--muted);
        cursor: pointer;
        border-radius: var(--radius-sm);
        transition: all 0.2s ease;
    }

    .tab-btn.active {
        background: var(--primary-light);
        color: var(--primary);
    }

    .iv-badge-danger {
        background: #fee2e2;
        color: #ef4444;
        border: 1px solid #fca5a5;
    }

    @media (max-width: 900px) {
        .presensi-grid { grid-template-columns: 1fr; }
        .rules-grid { grid-template-columns: 1fr; }
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .spinner-inline {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 0.8s linear infinite;
        vertical-align: middle;
        margin-right: 6px;
    }
</style>
@endpush

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
    <div style="font-size:13px; color:var(--muted); font-weight:500;">
        Beranda &nbsp;/&nbsp; <strong style="color:var(--ink);">Presensi &amp; Titik Lokasi GPS</strong>
    </div>
    <div style="display:flex; gap:8px; align-items:center;">
        <span class="iv-badge iv-badge-green" style="font-size:12px; padding:6px 14px; font-weight:700; display:inline-flex; align-items:center; gap:6px;">
            <span style="width:8px; height:8px; border-radius:50%; background:#22c55e; display:inline-block; animation:pulse 1.5s infinite;"></span>
            <i class="bi bi-geo-alt-fill me-1"></i> Presensi Real-Time WIB (Sistem Asli)
        </span>
    </div>
</div>

<div class="presensi-grid">

    <!-- Bagian Kiri: Perekaman Presensi ATAU Banner Hari Minggu (Libur) -->
    <div class="card">
        @if (!empty($isHariMinggu))
            <!-- Tampilan Hari Minggu: Selamat Waktunya Beristirahat -->
            <div style="background: linear-gradient(135deg, #071712 0%, #0d2e24 40%, #166b51 100%); color: #ffffff; padding: 32px 28px; border-radius: var(--radius); box-shadow: 0 10px 30px rgba(7, 25, 20, 0.25); position: relative; overflow: hidden; border: 1px solid rgba(255,255,255,0.15);">
                
                <!-- Ambient glow circles -->
                <div style="position:absolute; top:-60px; right:-60px; width:220px; height:220px; background:rgba(34, 197, 94, 0.15); filter:blur(50px); border-radius:50%; pointer-events:none;"></div>
                <div style="position:absolute; bottom:-40px; left:-40px; width:180px; height:180px; background:rgba(234, 179, 8, 0.1); filter:blur(40px); border-radius:50%; pointer-events:none;"></div>

                <div style="display:flex; flex-direction:column; gap:20px; position: relative; z-index: 2;">
                    
                    <div style="text-align:center;">
                        <div style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.12); backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,0.2); padding:6px 16px; border-radius:20px; font-size:12px; font-weight:600; color:#86efac; margin-bottom:14px;">
                            <i class="bi bi-stars me-1"></i> Hari Libur Operasional • Minggu
                        </div>

                        <h1 style="font-family:'Outfit', sans-serif; font-size:32px; font-weight:800; line-height:1.25; color:#ffffff; margin-bottom:10px; letter-spacing:-.02em;">
                            Minggu, Selamat Waktunya Beristirahat <i class="bi bi-cup-hot ms-1"></i>
                        </h1>

                        <p style="font-size:13.5px; color:#d1fae5; line-height:1.6; margin-bottom:18px;">
                            Sistem presensi tidak aktif pada hari Minggu. Nikmati akhir pekan Anda, manfaatkan waktu untuk bersantai dan mengisi kembali energi sebelum hari Senin!
                        </p>
                    </div>

                    <!-- Illustration image frame -->
                    <div style="text-align:center; margin: 4px 0;">
                        <img src="{{ asset('images/sunday_rest.jpg') }}" alt="Minggu Selamat Waktunya Beristirahat" style="width:100%; max-width:340px; border-radius:18px; box-shadow: 0 16px 36px rgba(0,0,0,0.4); border: 2px solid rgba(255,255,255,0.2); object-fit:cover; transition:transform 0.3s ease;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                    </div>

                    <!-- Countdown Timer Widget -->
                    <div style="background:rgba(0,0,0,0.3); border:1px solid rgba(255,255,255,0.18); border-radius:14px; padding:14px 18px; text-align:center; backdrop-filter:blur(10px);">
                        <div style="font-size:11px; text-transform:uppercase; letter-spacing:.08em; color:#a7f3d0; font-weight:700; margin-bottom:4px;">
                            <i class="bi bi-clock-history me-1"></i> Presensi Dibuka Kembali (Senin 09:00 WIB):
                        </div>
                        <div id="sundayCountdown" style="font-family:'Outfit',sans-serif; font-size:22px; font-weight:700; color:#ffffff;">
                            00 Jam : 00 Menit : 00 Detik
                        </div>
                    </div>

                    <div style="font-size:12px; color:#93c5fd; background:rgba(2, 132, 199, 0.2); padding:10px 14px; border-radius:10px; border:1px solid rgba(56, 189, 248, 0.3); display:flex; align-items:center; gap:8px;">
                        <span><i class="bi bi-lightbulb-fill text-warning"></i></span>
                        <span><strong>Tips Kesehatan Magang:</strong> Istirahat yang cukup meningkatkan konsentrasi dan kinerja magang hingga 40%.</span>
                    </div>

                </div>
            </div>
        @else
            <div class="card-head">
                <div>
                    <h2>Perekaman Presensi Harian</h2>
                    <p style="font-size:12.5px; color:var(--muted); margin-top:2px;">Verifikasi GPS Geofencing atau Pengajuan Sakit/Izin</p>
                </div>
                <span class="tag">{{ date('d M Y') }}</span>
            </div>

            <!-- Live Clock Banner -->
            <div class="live-clock-card">
                <div>
                    <div style="font-size:11px; text-transform:uppercase; letter-spacing:.08em; color:#86efac; font-weight:700;">Waktu Real-time</div>
                    <div class="live-clock-time" id="liveClock">00:00:00 WIB</div>
                </div>
                <div style="text-align:right;">
                    <span class="iv-badge iv-badge-green" style="font-size:11px; padding:3px 10px;">Sistem Aktif</span>
                    <div style="font-size:11px; color:#cfded7; margin-top:4px;">Inovindo Academy</div>
                </div>
            </div>

            <!-- Banner Aturan Jam Presensi -->
            <div class="rules-banner">
                <div style="font-weight:700; color:var(--ink); margin-bottom:4px;"><i class="bi bi-clock-history me-1"></i> Ketentuan Jam Presensi &amp; Kedisiplinan:</div>
                <div class="rules-grid">
                    <div class="rule-box rule-box-green">
                        <strong>Absen Masuk Tepat Waktu:</strong><br>
                        Pukul {{ $jamBukaConfig ?? '09:00' }} – {{ $jamBatasConfig ?? '09:05' }} WIB (Status: Hadir)
                    </div>
                    <div class="rule-box rule-box-red">
                        <strong>Absen Masuk Terlambat:</strong><br>
                        Lewat dari Pukul {{ $jamBatasConfig ?? '09:05' }} WIB (Ditandai Telat)
                    </div>
                    <div class="rule-box rule-box-green">
                        <strong>Absen Pulang Operasional:</strong><br>
                        Mulai Pukul {{ $jamPulangConfig ?? '17:00' }} WIB
                    </div>
                    <div class="rule-box rule-box-red">
                        <strong>Pulang Lebih Awal:</strong><br>
                        Sebelum {{ $jamPulangConfig ?? '17:00' }} WIB (Wajib Isi Alasan)
                    </div>
                </div>
            </div>

            @if (!$hariIni || !$hariIni->jam_masuk)
                <!-- Navigasi Tab Presensi (Hadir GPS / Sakit / Izin) -->
                <div class="tab-nav">
                    <button type="button" class="tab-btn active" id="tabHadir" onclick="switchPresensiType('hadir')"><i class="bi bi-geo-alt-fill me-1"></i> Absen Hadir (GPS)</button>
                    <button type="button" class="tab-btn" id="tabSakit" onclick="switchPresensiType('sakit')"><i class="bi bi-heart-pulse-fill me-1"></i> Sakit</button>
                    <button type="button" class="tab-btn" id="tabIzin" onclick="switchPresensiType('izin')"><i class="bi bi-envelope-fill me-1"></i> Izin</button>
                </div>

                <form method="POST" action="{{ route('mahasiswa.absensi.checkin') }}" id="formPresensi" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="jenis_presensi" id="jenis_presensi" value="hadir">
                    @if(request('demo_buka')) <input type="hidden" name="demo_buka" value="1"> @endif
                    @if(request('demo_telat')) <input type="hidden" name="demo_telat" value="1"> @endif

                    <!-- Bagian Form Hadir GPS -->
                    <div id="secHadir">
                        @if ($peserta->ruangan)
                            <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:10px 14px; margin-bottom:14px; font-size:12.5px; color:#166534; display:flex; justify-content:space-between; align-items:center;">
                                <span><i class="bi bi-geo-alt-fill me-1"></i> <strong>Penempatan Kerja Anda:</strong> {{ $peserta->ruangan->nama_ruangan }} ({{ $peserta->ruangan->lokasi ?: 'Gedung Inovindo' }})</span>
                                <a href="{{ route('mahasiswa.ruangan') }}" style="color:#047857; font-weight:700; text-decoration:underline;">Lihat Booking &amp; Teman Seruangan →</a>
                            </div>
                        @endif

                        <div class="iv-form-group">
                            <label for="ruangan_id">Pilih Ruangan Magang Tujuan <span style="color:var(--danger)">*</span></label>
                            <select name="ruangan_id" id="ruangan_id" class="iv-input" onchange="updateRuanganMap()">
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach ($ruangans as $r)
                                    <option value="{{ $r->id }}"
                                            data-lat="{{ $r->latitude }}"
                                            data-lng="{{ $r->longitude }}"
                                            data-radius="{{ $r->radius_meter ?? 50 }}"
                                            data-nama="{{ $r->nama_ruangan }}"
                                            {{ (old('ruangan_id', $peserta->ruangan_id ?? '') == $r->id) ? 'selected' : '' }}>
                                        {{ $r->nama_ruangan }} (Radius: {{ $r->radius_meter ?? 50 }}m) {{ ($peserta->ruangan_id ?? null) == $r->id ? '(Penempatan Ruangan Saya)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <!-- Peta Geolocation Interaktif -->
                        <div style="margin-bottom:14px;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                                <span style="font-size:13px; font-weight:600; color:var(--ink);">Peta Titik Koordinat &amp; Radius Geofence</span>
                                <button type="button" class="btn btn-sm btn-ghost" onclick="getLocation()"><i class="bi bi-arrow-repeat me-1"></i> Deteksi Ulang GPS</button>
                            </div>
                            <div id="presensiMap" class="map-frame"></div>
                        </div>

                        <!-- Status Deteksi Lokasi -->
                        <div id="statusBox" style="padding:10px 14px; border-radius:10px; font-size:13px; margin-bottom:16px; background:#f4f7f5; border:1px solid var(--line); display:flex; align-items:center; gap:8px;">
                            <span id="statusIcon"><i class="bi bi-geo-alt-fill text-primary"></i></span>
                            <span id="statusMsg">Mendeteksi koordinat lokasi GPS Anda...</span>
                        </div>

                        <div id="jarakBadge" style="display:none; margin-bottom:16px;"></div>

                        <button type="submit" id="btnCheckin" class="btn" style="width:100%; justify-content:center; padding:13px;" disabled>
                            <i class="bi bi-check2-circle me-1"></i> Rekam Absen Masuk Sekarang
                        </button>
                    </div>

                    <!-- Bagian Form Sakit & Izin -->
                    <div id="secSakitIzin" style="display:none;">
                        <div class="iv-form-group">
                            <label id="lblKeterangan">Alasan &amp; Keterangan <span style="color:var(--danger)">*</span></label>
                            <textarea name="keterangan" id="txtKeterangan" class="iv-input" rows="4" placeholder="Tuliskan keterangan/alasan secara lengkap..."></textarea>
                        </div>

                        <div class="iv-form-group">
                            <label id="lblLampiran">Upload Surat Keterangan / Dokumen Pendukung (Maks 5MB, PDF/JPG/PNG)</label>
                            <input type="file" name="lampiran" id="fileLampiran" class="iv-input" accept=".pdf,image/*">
                        </div>

                        <button type="submit" id="btnSubmitSakitIzin" class="btn" style="width:100%; justify-content:center; padding:13px; background:var(--warning);">
                            <i class="bi bi-send-fill me-1"></i> Kirim Form Sakit / Izin
                        </button>
                    </div>
                </form>
            @else
                <!-- Sudah Absen Masuk / Mengajukan Sakit/Izin -->
                @php
                    $isTelat = $hariIni->status === 'telat';
                    $isSakit = $hariIni->status === 'sakit';
                    $isIzin  = $hariIni->status === 'izin';
                    $isHadir = $hariIni->status === 'hadir';
                @endphp

                <div style="background:{{ $isTelat ? '#fee2e2' : ($isSakit || $isIzin ? '#fef3c7' : 'var(--jade-light)') }}; border:1px solid {{ $isTelat ? '#fca5a5' : ($isSakit || $isIzin ? '#fde68a' : 'rgba(22, 107, 81, 0.2)') }}; border-radius:var(--radius); padding:20px; text-align:center; margin-bottom:20px;">
                    <div style="font-size:38px; margin-bottom:6px;">
                        {!! $isTelat ? '<i class="bi bi-exclamation-circle-fill text-danger"></i>' : ($isSakit ? '<i class="bi bi-heart-pulse-fill text-warning"></i>' : ($isIzin ? '<i class="bi bi-envelope-open-fill text-primary"></i>' : '<i class="bi bi-check-circle-fill text-success"></i>')) !!}
                    </div>
                    <h3 style="font-family:'Outfit',sans-serif; font-size:18px; color:{{ $isTelat ? '#dc2626' : ($isSakit || $isIzin ? '#b45309' : 'var(--jade)') }}; margin-bottom:4px;">
                        @if ($isTelat)
                            Absen Masuk Tercatat (Terlambat)
                        @elseif ($isSakit)
                            Status Hari Ini: Sakit
                        @elseif ($isIzin)
                            Status Hari Ini: Izin
                        @else
                            Absen Masuk Berhasil Direkam (Tepat Waktu)
                        @endif
                    </h3>
                    <p style="font-size:13.5px; color:var(--ink);">
                        Tercatat masuk pukul <strong>{{ substr($hariIni->jam_masuk, 0, 5) }} WIB</strong> — Lokasi: <strong>{{ $hariIni->ruangan->nama_ruangan ?? $hariIni->lokasi }}</strong>.
                    </p>
                    @if ($hariIni->keterangan)
                        <p style="font-size:12px; color:var(--muted); margin-top:6px;">
                            Keterangan: {{ $hariIni->keterangan }}
                        </p>
                    @endif
                    @if ($hariIni->lampiran)
                        <div style="margin-top:8px;">
                            <a href="{{ asset($hariIni->lampiran) }}" target="_blank" class="btn btn-sm btn-ghost" style="font-size:12px;">
                                <i class="bi bi-paperclip me-1"></i> Lihat Lampiran Surat Dokumen
                            </a>
                        </div>
                    @endif
                </div>

                @if (!$hariIni->jam_keluar && in_array($hariIni->status, ['hadir', 'telat']))
                    @php
                        $currentTime = date('H:i');
                        $isDemoPulangCepat = request('demo_pulang_cepat') == '1';
                        $isDemoPulangNormal = request('demo_pulang_normal') == '1';

                        $isPulangCepat = ($isDemoPulangCepat || ($currentTime < '17:00' && !$isDemoPulangNormal));
                    @endphp

                    <form method="POST" action="{{ route('mahasiswa.absensi.checkout') }}">
                        @csrf
                        @if ($isDemoPulangCepat)
                            <input type="hidden" name="demo_pulang_cepat" value="1">
                        @endif

                        @if ($isPulangCepat)
                            <div style="background:#fffbe8; border:1.5px dashed #fde68a; border-radius:var(--radius); padding:20px; margin-bottom:16px;">
                                <div style="display:flex; align-items:flex-start; gap:10px; margin-bottom:12px; color:#b45309;">
                                    <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size:24px; line-height:1;"></i>
                                    <div>
                                        <strong style="font-size:14px;">Pengajuan Pulang Cepat (Izin Meninggalkan Kantor)</strong>
                                        <div style="font-size:12px; color:#92400e; margin-top:2px; line-height:1.4;">
                                            Jam operasional resmi belum berakhir (Normal: 17:00 WIB). Karena Anda mencatat kepulangan sebelum pukul 17:00, mohon sertakan alasan / kendala Anda secara lengkap agar tercatat ke Admin HRD.
                                        </div>
                                    </div>
                                </div>

                                <div class="iv-form-group" style="margin-bottom:14px;">
                                    <label for="alasan_pulang_cepat" style="font-size:12.5px; font-weight:700; color:#92400e; display:block; margin-bottom:6px;">
                                        Alasan &amp; Kendala Pulang Cepat <span style="color:var(--danger)">*</span>
                                    </label>
                                    <textarea name="alasan_pulang_cepat" id="alasan_pulang_cepat" class="iv-input" rows="3" required
                                        placeholder="Contoh: Sakit mendadak saat jam kerja, ada bimbingan skripsi / ujian dari kampus, atau kendala pribadi..."
                                        style="background:#fff; border-color:#fcd34d; font-size:13px;"></textarea>
                                </div>

                                <button type="submit" class="btn" style="width:100%; justify-content:center; background:linear-gradient(135deg, #d97706 0%, #b45309 100%); color:#fff; padding:12px; font-weight:700;">
                                    <i class="bi bi-box-arrow-right me-1"></i> Rekam Absen Pulang (Pengajuan Pulang Cepat)
                                </button>
                            </div>
                        @else
                            <div style="background:#fff; border:1.5px dashed var(--line); border-radius:var(--radius); padding:18px; margin-bottom:16px; text-align:center;">
                                <p style="font-size:13.5px; color:var(--muted); margin-bottom:14px;">
                                    Jam Operasional Pulang: <strong>17:00 – 18:00 WIB</strong>.<br>
                                    Tekan tombol di bawah saat akan mencatat kepulangan harian Anda.
                                </p>
                                <button type="submit" class="btn" style="width:100%; justify-content:center; background:linear-gradient(135deg, #071712 0%, #166b51 100%); padding:12px;">
                                    <i class="bi bi-box-arrow-right me-1"></i> Rekam Absen Pulang Normal
                                </button>
                            </div>
                        @endif
                    </form>
                @elseif ($hariIni->jam_keluar)
                    @php
                        $isCheckoutLate = substr($hariIni->jam_keluar, 0, 5) > '18:00';
                    @endphp
                    <div style="background:{{ $hariIni->is_pulang_cepat ? '#fffbe8' : ($isCheckoutLate ? '#fee2e2' : '#e0f2fe') }}; border:1px solid {{ $hariIni->is_pulang_cepat ? '#fde68a' : ($isCheckoutLate ? '#fca5a5' : '#bae6fd') }}; border-radius:var(--radius); padding:16px; text-align:center; margin-bottom:20px;">
                        <span class="iv-badge {{ $hariIni->is_pulang_cepat ? 'iv-badge-warn' : ($isCheckoutLate ? 'iv-badge-danger' : 'iv-badge-blue') }}" style="font-size:13px; font-weight:700;">
                            <i class="bi bi-check2-circle me-1"></i> Selesai: Absen Pulang Tercatat Pukul {{ substr($hariIni->jam_keluar, 0, 5) }} WIB {{ $hariIni->is_pulang_cepat ? '(Pulang Cepat / Izin)' : ($isCheckoutLate ? '(Lewat dari 18:00 WIB)' : '') }}
                        </span>
                        @if ($hariIni->alasan_pulang_cepat)
                            <div style="margin-top:8px; font-size:12.5px; color:#92400e; background:rgba(254, 243, 199, 0.7); padding:8px 12px; border-radius:8px; display:inline-block; border:1px solid #fde68a;">
                                <strong><i class="bi bi-chat-quote me-1"></i> Alasan Pulang Cepat:</strong> "{{ $hariIni->alasan_pulang_cepat }}"
                            </div>
                        @endif
                    </div>
                @endif
            @endif
        @endif
    </div>

    <!-- Bagian Kanan: Riwayat Presensi & Statistik Singkat -->
    <div>
        <div class="card" style="margin-bottom:20px;">
            <div class="card-head" style="flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                <div>
                    <h2><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Statistik &amp; Rekapan Kedisiplinan</h2>
                    <p style="font-size:12px; color:var(--muted); margin-top:2px;">Periode: <strong>{{ $labelPeriode }}</strong></p>
                </div>
                <form method="GET" action="{{ route('mahasiswa.presensi') }}" style="display:flex; gap:6px; align-items:center;">
                    @if(request('demo_buka')) <input type="hidden" name="demo_buka" value="1"> @endif
                    @if(request('demo_telat')) <input type="hidden" name="demo_telat" value="1"> @endif
                    @if(request('demo_pulang_cepat')) <input type="hidden" name="demo_pulang_cepat" value="1"> @endif
                    @if(request('demo_pulang_normal')) <input type="hidden" name="demo_pulang_normal" value="1"> @endif

                    <select name="bulan" class="iv-input" style="font-size:12px; padding:6px 10px;" onchange="this.form.submit()">
                        <option value="all" {{ $selectedBulan == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                        @foreach ($daftarBulan as $key => $val)
                            <option value="{{ $key }}" {{ $selectedBulan == $key ? 'selected' : '' }}>
                                {{ $val }}
                            </option>
                        @endforeach
                    </select>

                    <select name="tahun" class="iv-input" style="font-size:12px; padding:6px 10px;" onchange="this.form.submit()">
                        @foreach (['2024', '2025', '2026', '2027'] as $yr)
                            <option value="{{ $yr }}" {{ $selectedTahun == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <!-- Grid 4 Box Statistik Presensi & Keterlambatan -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; text-align:center;">
                <div style="padding:14px; background:#f0fdf4; border-radius:var(--radius); border:1px solid #bbf7d0;">
                    <div style="font-family:'Outfit',sans-serif; font-size:28px; font-weight:700; color:#166534;">{{ $hadirBulanIni }}</div>
                    <div style="font-size:12px; color:#166534; font-weight:600;">Hadir Tepat Waktu</div>
                </div>

                <!-- BOX HITUNGAN OTOMATIS TERLAMBAT PER BULAN -->
                <div style="padding:14px; background:{{ $telatBulanIni > 0 ? '#fef2f2' : '#fafafa' }}; border-radius:var(--radius); border:1px solid {{ $telatBulanIni > 0 ? '#fca5a5' : '#e2e8f0' }};">
                    <div style="font-family:'Outfit',sans-serif; font-size:28px; font-weight:700; color:{{ $telatBulanIni > 0 ? '#dc2626' : '#64748b' }};">
                        {{ $telatBulanIni }}
                    </div>
                    <div style="font-size:12px; color:{{ $telatBulanIni > 0 ? '#dc2626' : '#64748b' }}; font-weight:600;">
                        Total Terlambat (Kali)
                    </div>
                </div>

                <div style="padding:14px; background:#f8fafc; border-radius:var(--radius); border:1px solid #e2e8f0;">
                    <div style="font-family:'Outfit',sans-serif; font-size:28px; font-weight:700; color:#0284c7;">{{ $sakitBulanIni + $izinBulanIni }}</div>
                    <div style="font-size:12px; color:#0369a1; font-weight:600;">Sakit / Izin</div>
                </div>

                <div style="padding:14px; background:#f8fafc; border-radius:var(--radius); border:1px solid #e2e8f0;">
                    <div style="font-family:'Outfit',sans-serif; font-size:28px; font-weight:700; color:{{ $persentaseKedisiplinan >= 80 ? 'var(--jade)' : '#dc2626' }};">
                        {{ $persentaseKedisiplinan }}%
                    </div>
                    <div style="font-size:12px; color:var(--muted); font-weight:600;">Kedisiplinan Waktu</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h2>Riwayat Kehadiran ({{ $labelPeriode }})</h2>
                    <p style="font-size:12px; color:var(--muted); margin-top:2px;">Catatan presensi GPS &amp; Izin/Sakit periode {{ $labelPeriode }}</p>
                </div>
                <span class="tag">{{ $riwayat->count() }} Rekaman</span>
            </div>

            @if ($riwayat->isEmpty())
                <div class="empty">
                    <strong>Belum Ada Catatan Kehadiran</strong>
                    Riwayat presensi harian Anda akan ditampilkan di sini.
                </div>
            @else
                <div class="iv-table-wrap">
                    <table class="iv-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Lokasi / Keterangan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $row)
                                <tr>
                                    <td><strong>{{ $row->tanggal->format('d M') }}</strong></td>
                                    <td>{{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '-' }}</td>
                                    <td>
                                        {{ $row->jam_keluar ? substr($row->jam_keluar, 0, 5) : '—' }}
                                        @if($row->is_pulang_cepat || $row->alasan_pulang_cepat)
                                            <div style="font-size:10px; color:#b45309; font-weight:700;"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Pulang Cepat</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-size:12.5px;">{{ $row->ruangan->nama_ruangan ?? $row->lokasi ?? '-' }}</div>
                                        @if($row->alasan_pulang_cepat)
                                            <div style="font-size:11px; color:#92400e; font-style:italic; margin-top:2px;"><strong><i class="bi bi-chat-quote me-1"></i> Alasan Pulang Cepat:</strong> "{{ $row->alasan_pulang_cepat }}"</div>
                                        @endif
                                        @if($row->jarak_meter)
                                            <div style="font-size:11px; color:var(--muted);">{{ round($row->jarak_meter) }}m</div>
                                        @endif
                                        @if($row->lampiran)
                                            <a href="{{ asset($row->lampiran) }}" target="_blank" style="font-size:11px; color:#0284c7; text-decoration:underline;"><i class="bi bi-paperclip me-1"></i> Dokumen Lampiran</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($row->status === 'hadir')
                                            <span class="iv-badge iv-badge-green">Tepat Waktu</span>
                                        @elseif ($row->status === 'telat')
                                            <span class="iv-badge iv-badge-danger">Terlambat</span>
                                        @elseif ($row->status === 'sakit')
                                            <span class="iv-badge iv-badge-warn">Sakit</span>
                                        @elseif ($row->status === 'izin')
                                            <span class="iv-badge iv-badge-blue">Izin</span>
                                        @else
                                            <span class="iv-badge iv-badge-warn">{{ ucfirst($row->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    // Digital Clock Real-time & Check Waktu Presensi
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        const clockEl = document.getElementById('liveClock');
        if (clockEl) {
            clockEl.textContent = `${h}:${m}:${s} WIB`;
        }

        checkWaktuPresensi();
    }

    function checkWaktuPresensi() {
        const btnCheckin = document.getElementById('btnCheckin');
        const statusMsg = document.getElementById('statusMsg');
        const selectRuangan = document.getElementById('ruangan_id');
        const isRoomSelected = selectRuangan && selectRuangan.value;

        const now = new Date();
        const hours = now.getHours();
        const minutes = now.getMinutes();
        const currentMins = hours * 60 + minutes;

        const limitMins = 9 * 60 + 5; // 09:05 WIB

        if (currentMins <= limitMins) {
            // 00:00 - 09:05 WIB -> Tepat Waktu!
            if (isRoomSelected && btnCheckin) {
                btnCheckin.removeAttribute('disabled');
                btnCheckin.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Rekam Absen Masuk Real-Time (Tepat Waktu)';
                btnCheckin.style.background = 'linear-gradient(135deg, #071712 0%, #166b51 100%)';
                btnCheckin.style.cursor = 'pointer';
            }
            if (statusMsg && !statusMsg.innerHTML.includes('GPS')) {
                statusMsg.innerHTML = '<strong><i class="bi bi-check-circle-fill text-success me-1"></i> Presensi Real-Time Tepat Waktu:</strong> Batas Tepat Waktu sampai Pukul 09:05 WIB.';
            }
        } else {
            // Lewat 09:05 WIB -> Terlambat!
            if (isRoomSelected && btnCheckin) {
                btnCheckin.removeAttribute('disabled');
                btnCheckin.innerHTML = '<i class="bi bi-clock-history me-1"></i> Rekam Absen Masuk Real-Time (Ditandai Terlambat)';
                btnCheckin.style.background = '#dc2626';
                btnCheckin.style.cursor = 'pointer';
            }
            if (statusMsg && !statusMsg.innerHTML.includes('GPS')) {
                statusMsg.innerHTML = '<strong><i class="bi bi-exclamation-circle-fill text-danger me-1"></i> Presensi Real-Time (Terlambat):</strong> Pukul 09:05 WIB telah terlewati.';
            }
        }
    }

    setInterval(updateClock, 1000);
    updateClock();

    let map = null;
    let userMarker = null;
    let roomMarker = null;
    let radiusCircle = null;
    let userLat = null;
    let userLng = null;
    let watchId = null;

    function switchPresensiType(type) {
        document.getElementById('jenis_presensi').value = type;
        
        document.getElementById('tabHadir').classList.remove('active');
        document.getElementById('tabSakit').classList.remove('active');
        document.getElementById('tabIzin').classList.remove('active');

        const secHadir = document.getElementById('secHadir');
        const secSakitIzin = document.getElementById('secSakitIzin');
        const txtKeterangan = document.getElementById('txtKeterangan');
        const selectRuangan = document.getElementById('ruangan_id');

        if (type === 'hadir') {
            document.getElementById('tabHadir').classList.add('active');
            secHadir.style.display = 'block';
            secSakitIzin.style.display = 'none';
            selectRuangan.setAttribute('required', 'required');
            txtKeterangan.removeAttribute('required');
        } else {
            if (type === 'sakit') {
                document.getElementById('tabSakit').classList.add('active');
                document.getElementById('lblKeterangan').innerHTML = 'Alasan & Detail Sakit <span style="color:var(--danger)">*</span>';
                document.getElementById('btnSubmitSakitIzin').innerHTML = '<i class="bi bi-heart-pulse-fill me-1"></i> Kirim Form Pengajuan Sakit';
                document.getElementById('btnSubmitSakitIzin').style.background = '#f59e0b';
            } else {
                document.getElementById('tabIzin').classList.add('active');
                document.getElementById('lblKeterangan').innerHTML = 'Alasan & Detail Izin <span style="color:var(--danger)">*</span>';
                document.getElementById('btnSubmitSakitIzin').innerHTML = '<i class="bi bi-envelope-fill me-1"></i> Kirim Form Pengajuan Izin';
                document.getElementById('btnSubmitSakitIzin').style.background = '#0284c7';
            }
            secHadir.style.display = 'none';
            secSakitIzin.style.display = 'block';
            selectRuangan.removeAttribute('required');
            txtKeterangan.setAttribute('required', 'required');
        }
    }

    function initMap(lat, lng) {
        const mapContainer = document.getElementById('presensiMap');
        if (!mapContainer) return;

        if (!map) {
            map = L.map('presensiMap').setView([lat, lng], 17);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
        } else {
            map.setView([lat, lng], 17);
        }

        if (userMarker) map.removeLayer(userMarker);

        userMarker = L.marker([lat, lng], {
            title: "Posisi Real-Time Anda"
        }).addTo(map).bindPopup("<b>Lokasi Real-Time Anda</b><br>Koordinat: " + lat.toFixed(6) + ", " + lng.toFixed(6)).openPopup();

        updateRuanganMap();
    }

    function updateGpsStatusUI(lat, lng, accuracy, isLocked) {
        const statusBox = document.getElementById('statusBox');
        const statusMsg = document.getElementById('statusMsg');
        if (!statusBox || !statusMsg) return;

        if (isLocked) {
            statusBox.style.background = "#dcfce7";
            statusBox.style.borderColor = "#86efac";
        } else if (accuracy && accuracy <= 50) {
            statusBox.style.background = "#dff4eb";
            statusBox.style.borderColor = "#a7f3d0";
        } else {
            statusBox.style.background = "#fef3c7";
            statusBox.style.borderColor = "#fde68a";
        }

        const accuracyText = accuracy ? ` (Akurasi: ±${accuracy}m)` : '';
        const titleText = isLocked ? "GPS Real-Time Terkunci Persis saat Absen" : "<i class='bi bi-geo-alt-fill text-primary me-1'></i> GPS Terdeteksi Real-Time";

        statusMsg.innerHTML = "<strong>" + titleText + ":</strong> [" + lat.toFixed(6) + ", " + lng.toFixed(6) + "]" + accuracyText;
    }

    function startGpsTracking() {
        const statusBox = document.getElementById('statusBox');
        const statusMsg = document.getElementById('statusMsg');

        if (!navigator.geolocation) {
            if (statusBox) {
                statusBox.style.background = "#fee2e2";
                statusBox.style.borderColor = "#fca5a5";
            }
            if (statusMsg) {
                statusMsg.innerHTML = "<strong><i class='bi bi-exclamation-triangle-fill text-danger me-1'></i> Perangkat / browser Anda tidak mendukung fitur lokasi GPS.</strong>";
            }
            return;
        }

        if (statusMsg) {
            statusMsg.innerHTML = "<strong><i class='bi bi-broadcast me-1 text-primary'></i> Mendeteksi koordinat GPS lokasi real-time Anda saat ini...</strong>";
        }

        // Ambil posisi presisi terkini dari GPS browser
        navigator.geolocation.getCurrentPosition(
            function(position) {
                userLat = position.coords.latitude;
                userLng = position.coords.longitude;
                const accuracy = Math.round(position.coords.accuracy);

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');
                if (latInput) latInput.value = userLat;
                if (lngInput) lngInput.value = userLng;

                updateGpsStatusUI(userLat, userLng, accuracy, false);
                initMap(userLat, userLng);

                const btnCheckin = document.getElementById('btnCheckin');
                if (btnCheckin && document.getElementById('ruangan_id') && document.getElementById('ruangan_id').value) {
                    btnCheckin.removeAttribute('disabled');
                }
            },
            function(error) {
                console.warn("Real GPS error:", error.message);
                if (statusBox) {
                    statusBox.style.background = "#fee2e2";
                    statusBox.style.borderColor = "#fca5a5";
                }
                if (statusMsg) {
                    statusMsg.innerHTML = "<strong><i class='bi bi-exclamation-triangle-fill text-danger me-1'></i> Akses GPS Ditolak / Tidak Aktif:</strong> Harap aktifkan GPS & izinkan akses lokasi pada browser Anda untuk dapat melakukan presensi.";
                }
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
        );

        // Continuous watch for position updates
        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
        }

        watchId = navigator.geolocation.watchPosition(
            function(position) {
                userLat = position.coords.latitude;
                userLng = position.coords.longitude;
                const accuracy = Math.round(position.coords.accuracy);

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');
                if (latInput) latInput.value = userLat;
                if (lngInput) lngInput.value = userLng;

                updateGpsStatusUI(userLat, userLng, accuracy, false);
                if (!map) {
                    initMap(userLat, userLng);
                } else if (userMarker) {
                    userMarker.setLatLng([userLat, userLng]);
                    userMarker.setPopupContent("<b>Lokasi Real-Time Anda</b><br>Koordinat: " + userLat.toFixed(6) + ", " + userLng.toFixed(6));
                    updateRuanganMap();
                }

                const btnCheckin = document.getElementById('btnCheckin');
                if (btnCheckin && document.getElementById('ruangan_id') && document.getElementById('ruangan_id').value) {
                    btnCheckin.removeAttribute('disabled');
                }
            },
            function(error) {
                console.warn("WatchPosition info:", error.message);
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 5000 }
        );
    }

    function getLocation() {
        startGpsTracking();
    }

    function updateRuanganMap() {
        const select = document.getElementById('ruangan_id');
        if (!select) return;
        const selected = select.options[select.selectedIndex];
        const btnCheckin = document.getElementById('btnCheckin');
        const jarakBadge = document.getElementById('jarakBadge');

        if (!selected || !selected.value) {
            if (btnCheckin) btnCheckin.setAttribute('disabled', 'disabled');
            if (jarakBadge) jarakBadge.style.display = 'none';
            return;
        }

        if (!selected.dataset.lat) return;

        const roomLat = parseFloat(selected.dataset.lat);
        const roomLng = parseFloat(selected.dataset.lng);
        const radius = parseInt(selected.dataset.radius) || 50;
        const nama = selected.dataset.nama || "Lokasi Ruangan";

        if (map) {
            if (roomMarker) map.removeLayer(roomMarker);
            if (radiusCircle) map.removeLayer(radiusCircle);

            roomMarker = L.marker([roomLat, roomLng], {
                icon: L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            }).addTo(map).bindPopup("<b>" + nama + "</b><br>Radius: " + radius + "m");

            radiusCircle = L.circle([roomLat, roomLng], {
                color: '#166b51',
                fillColor: '#166b51',
                fillOpacity: 0.15,
                radius: radius
            }).addTo(map);
        }

        if (userLat && userLng) {
            const jarak = hitungJarak(userLat, userLng, roomLat, roomLng);
            if (jarakBadge) {
                jarakBadge.style.display = 'block';
                if (jarak <= radius) {
                    jarakBadge.innerHTML = '<span class="iv-badge iv-badge-green" style="font-size:13px; padding:6px 14px;"><i class="bi bi-check2-circle me-1"></i> Anda Berada Di Dalam Radius Kantor (' + Math.round(jarak) + ' meter)</span>';
                } else {
                    jarakBadge.innerHTML = '<span class="iv-badge iv-badge-warn" style="font-size:13px; padding:6px 14px;"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Jarak Anda: ' + Math.round(jarak) + ' meter (Batas: ' + radius + 'm). Presensi akan ditinjau admin.</span>';
                }
            }

            if (btnCheckin) btnCheckin.removeAttribute('disabled');
        }
    }

    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    function updateSundayCountdown() {
        const countdownEl = document.getElementById('sundayCountdown');
        if (!countdownEl) return;

        const now = new Date();
        const target = new Date();
        const day = now.getDay();
        let daysUntilMonday = (1 + 7 - day) % 7;
        if (daysUntilMonday === 0 && now.getHours() >= 9) {
            daysUntilMonday = 7;
        }
        target.setDate(now.getDate() + daysUntilMonday);
        target.setHours(9, 0, 0, 0);

        const diff = target - now;
        if (diff <= 0) {
            countdownEl.textContent = "Sistem presensi telah dibuka!";
            return;
        }

        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        countdownEl.textContent = `${String(hours).padStart(2, '0')} Jam : ${String(minutes).padStart(2, '0')} Menit : ${String(seconds).padStart(2, '0')} Detik`;
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateSundayCountdown();
        setInterval(updateSundayCountdown, 1000);

        startGpsTracking();

        const formPresensi = document.getElementById('formPresensi');
        if (formPresensi) {
            formPresensi.addEventListener('submit', function(e) {
                const jenisPresensi = document.getElementById('jenis_presensi').value;
                if (jenisPresensi !== 'hadir') return; // Submit langsung jika Sakit / Izin

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');

                if (!latInput.value || !lngInput.value || !userLat || !userLng) {
                    e.preventDefault();
                    alert("Lokasi GPS Anda belum terdeteksi. Pastikan GPS perangkat Anda sudah aktif dan Anda telah mengizinkan akses lokasi pada browser.");
                    return false;
                }

                const btnCheckin = document.getElementById('btnCheckin');
                if (btnCheckin) {
                    btnCheckin.disabled = true;
                    btnCheckin.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Mengirim Presensi Masuk...';
                }
            });
        }
    });
</script>
@endpush
