@extends('layouts.app')

@section('title', 'Manajemen Jam Masuk & Operasional')
@section('subtitle', 'Atur jadwal jam buka presensi masuk, batas toleransi keterlambatan, jam pulang, dan jadwal briefing harian')

@section('content')

<div style="max-width:800px; margin:0 auto;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:14px;">
        <div>
            <h2 style="font-size:20px; margin-bottom:4px;">Konfigurasi Jam Kerja & Presensi</h2>
            <p class="lead" style="font-size:13px; margin:0;">Perubahan jam operasional di bawah ini langsung berlaku untuk seluruh proses validasi absensi GPS dan pembukaan form briefing harian peserta.</p>
        </div>
        <div>
            <a href="{{ route('admin.absensi.index') }}" class="btn btn-sm btn-ghost">
                📍 Kembali ke Audit Presensi
            </a>
        </div>
    </div>

    <!-- PREVIEW RINGKASAN AKTIF -->
    <div class="card" style="margin-bottom:24px; background:linear-gradient(135deg, rgba(16,185,129,0.06) 0%, rgba(2,132,199,0.06) 100%); border:1px solid rgba(16,185,129,0.25);">
        <div style="font-size:13px; font-weight:800; color:var(--text-main); margin-bottom:12px; display:flex; align-items:center; gap:8px;">
            <span>⚡</span> Ringkasan Jadwal Operasional Aktif Saat Ini
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:14px;">
            <div style="background:#ffffff; padding:12px 14px; border-radius:10px; border:1px solid var(--line);">
                <div style="font-size:11px; color:var(--text-muted);">PRESENSI MASUK</div>
                <div style="font-size:18px; font-weight:800; color:#047857; margin-top:2px;">{{ $jamMasukBuka }} WIB</div>
                <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">Tepat Waktu s/d <strong>{{ $jamMasukBatas }} WIB</strong></div>
            </div>
            <div style="background:#ffffff; padding:12px 14px; border-radius:10px; border:1px solid var(--line);">
                <div style="font-size:11px; color:var(--text-muted);">JAM PULANG MINIMAL</div>
                <div style="font-size:18px; font-weight:800; color:#0284c7; margin-top:2px;">{{ $jamPulangMinimal }} WIB</div>
                <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">Sebelumnya dianggap Pulang Cepat</div>
            </div>
            <div style="background:#ffffff; padding:12px 14px; border-radius:10px; border:1px solid var(--line);">
                <div style="font-size:11px; color:var(--text-muted);">BRIEFING PAGI</div>
                <div style="font-size:18px; font-weight:800; color:#d97706; margin-top:2px;">{{ $briefingPagiMulai }} - {{ $briefingPagiSelesai }}</div>
                <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">Lewat jam {{ $briefingPagiSelesai }} tertutup</div>
            </div>
            <div style="background:#ffffff; padding:12px 14px; border-radius:10px; border:1px solid var(--line);">
                <div style="font-size:11px; color:var(--text-muted);">BRIEFING SORE</div>
                <div style="font-size:18px; font-weight:800; color:#6366f1; margin-top:2px;">{{ $briefingSoreMulai }} - {{ $briefingSoreSelesai }}</div>
                <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">Laporan capaian harian</div>
            </div>
        </div>
    </div>

    <!-- FORM EDIT JAM KERJA -->
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Formulir Perubahan Jam Kerja & Briefing</h2>
                <p style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">Sesuaikan jam operasional dengan kebijakan kantor PT Inovindo Media dan Digital</p>
            </div>
            <span class="tag gold">Format 24 Jam (JJ:MM)</span>
        </div>

        <form action="{{ route('admin.pengaturan.jam.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- BAGIAN 1: JAM MASUK & KELUAR -->
            <div style="font-size:14px; font-weight:800; color:var(--text-main); margin-bottom:14px; padding-bottom:6px; border-bottom:1px solid var(--line); display:flex; align-items:center; gap:8px;">
                <span>📍</span> 1. Jam Masuk & Pulang Presensi GPS
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                <div class="iv-form-group">
                    <label>Jam Buka Presensi Masuk <span style="color:var(--danger)">*</span></label>
                    <input type="time" name="jam_masuk_buka" value="{{ old('jam_masuk_buka', $jamMasukBuka) }}" required class="iv-input">
                    <small style="color:var(--text-muted); font-size:11.5px; margin-top:4px; display:block;">Sebelum jam ini tombol check-in masuk terkunci bagi peserta.</small>
                </div>
                <div class="iv-form-group">
                    <label>Batas Tepat Waktu (Telat) <span style="color:var(--danger)">*</span></label>
                    <input type="time" name="jam_masuk_batas" value="{{ old('jam_masuk_batas', $jamMasukBatas) }}" required class="iv-input">
                    <small style="color:var(--text-muted); font-size:11.5px; margin-top:4px; display:block;">Check-in setelah waktu ini otomatis berstatus <strong>Telat (Kuning/Merah)</strong>.</small>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px;">
                <div class="iv-form-group">
                    <label>Jam Pulang Minimal <span style="color:var(--danger)">*</span></label>
                    <input type="time" name="jam_pulang_minimal" value="{{ old('jam_pulang_minimal', $jamPulangMinimal) }}" required class="iv-input">
                    <small style="color:var(--text-muted); font-size:11.5px; margin-top:4px; display:block;">Check-out sebelum jam ini mewajibkan peserta mengisi alasan pulang cepat.</small>
                </div>
                <div class="iv-form-group">
                    <label>Toleransi Menit Keterlambatan</label>
                    <input type="number" name="toleransi_menit" value="{{ old('toleransi_menit', $toleransiMenit) }}" min="0" max="60" class="iv-input">
                    <small style="color:var(--text-muted); font-size:11.5px; margin-top:4px; display:block;">Rentang toleransi menit dari jam buka (default: 5 menit).</small>
                </div>
            </div>

            <!-- BAGIAN 2: JADWAL BRIEFING -->
            <div style="font-size:14px; font-weight:800; color:var(--text-main); margin-bottom:14px; padding-bottom:6px; border-bottom:1px solid var(--line); display:flex; align-items:center; gap:8px;">
                <span>☀️</span> 2. Batas Waktu Platform Briefing Harian
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                <div class="iv-form-group">
                    <label>Jam Buka Briefing Pagi</label>
                    <input type="time" name="briefing_pagi_mulai" value="{{ old('briefing_pagi_mulai', $briefingPagiMulai) }}" class="iv-input">
                </div>
                <div class="iv-form-group">
                    <label>Batas Tutup Briefing Pagi <span style="color:var(--danger)">*</span></label>
                    <input type="time" name="briefing_pagi_selesai" value="{{ old('briefing_pagi_selesai', $briefingPagiSelesai) }}" class="iv-input">
                    <small style="color:var(--danger); font-size:11.5px; margin-top:4px; display:block;">Pukul {{ $briefingPagiSelesai }} WIB form ditutup & peserta tidak bisa mengisi lagi.</small>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px;">
                <div class="iv-form-group">
                    <label>Jam Buka Briefing Sore</label>
                    <input type="time" name="briefing_sore_mulai" value="{{ old('briefing_sore_mulai', $briefingSoreMulai) }}" class="iv-input">
                </div>
                <div class="iv-form-group">
                    <label>Batas Tutup Briefing Sore</label>
                    <input type="time" name="briefing_sore_selesai" value="{{ old('briefing_sore_selesai', $briefingSoreSelesai) }}" class="iv-input">
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="reset" class="btn btn-ghost">Reset Nilai</button>
                <button type="submit" class="btn">💾 Simpan Perubahan Jam</button>
            </div>
        </form>
    </div>

</div>

@endsection
