@extends('layouts.app')

@section('title', 'Profil Saya')
@section('subtitle', 'Biodata resmi dan informasi akun peserta magang')

@push('styles')
<style>
    .profile-layout {
        display: grid;
        grid-template-columns: 290px 1fr;
        gap: 24px;
        align-items: start;
    }

    .card-profile {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 24px 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        text-align: center;
        margin-bottom: 20px;
    }

    .avatar-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 16px;
    }

    .avatar-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ef4444; /* Accent ring matching screenshot */
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    .avatar-initial {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #166b51 0%, #071712 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        font-weight: 700;
        border: 4px solid #ef4444;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    .btn-photo-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 9px 14px;
        background: #2563eb;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 14px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .btn-photo-trigger:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .academic-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-top: 20px;
        text-align: left;
    }

    .academic-item {
        margin-bottom: 12px;
    }
    .academic-item:last-child { margin-bottom: 0; }
    .academic-label {
        font-size: 11.5px;
        color: var(--muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }
    .academic-value {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--ink);
        margin-top: 2px;
    }

    /* Right Card & Detail Table */
    .card-detail {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .profile-tabs {
        display: flex;
        gap: 4px;
        background: #f1f5f9;
        padding: 6px 12px;
        border-bottom: 1px solid #e2e8f0;
        overflow-x: auto;
    }

    .tab-item {
        padding: 9px 18px;
        border: none;
        background: none;
        font-size: 13.5px;
        font-weight: 600;
        color: #64748b;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .tab-item.active {
        background: #2563eb;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
    }

    .detail-header-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 24px;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
    }

    .btn-edit-data {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fbbf24;
        color: #78350f;
        border: 1px solid #f59e0b;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.2);
    }

    .btn-edit-data:hover {
        background: #f59e0b;
        color: #ffffff;
    }

    /* Structured Profile Table Grid */
    .profile-table {
        width: 100%;
        border-collapse: collapse;
    }

    .profile-table tr {
        border-bottom: 1px solid #f1f5f9;
    }

    .profile-table tr:nth-child(even) {
        background: #fafafa;
    }

    .profile-table th {
        width: 28%;
        padding: 16px 24px;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        text-align: left;
        vertical-align: top;
        background: rgba(248, 250, 252, 0.6);
        border-right: 1px solid #f1f5f9;
    }

    .profile-table td {
        padding: 16px 24px;
        font-size: 13.5px;
        color: #0f172a;
        vertical-align: top;
        line-height: 1.6;
    }

    .sub-label {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 2px;
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-card {
        background: #ffffff;
        border-radius: 16px;
        width: 100%;
        max-width: 720px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        border: 1px solid var(--line);
    }

    .modal-head {
        padding: 18px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }

    .modal-body {
        padding: 24px;
    }

    .modal-close-btn {
        background: none;
        border: none;
        font-size: 22px;
        color: #64748b;
        cursor: pointer;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .iv-form-group {
        margin-bottom: 16px;
    }

    .iv-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .iv-form-control {
        width: 100%;
        padding: 9px 13px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 13.5px;
        transition: border 0.15s ease;
    }

    .iv-form-control:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }

    select.iv-form-control {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2523475569' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px;
        padding-right: 40px;
        cursor: pointer;
    }

    @media (max-width: 900px) {
        .profile-layout { grid-template-columns: 1fr; }
        .form-grid-2 { grid-template-columns: 1fr; }
        .profile-table th { width: 35%; }
    }
</style>
@endpush

@section('content')

@php
    $peserta = auth()->user()->pesertaMagang;
@endphp

@if (session('success'))
    <div style="background:#dcfce7; border:1px solid #86efac; color:#15803d; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:8px;">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="profile-layout">

    <!-- Kolom Kiri: Ringkasan Profil & Foto -->
    <div>
        <div class="card-profile">
            <div class="avatar-wrapper">
                @if(!empty($peserta->foto))
                    <img src="{{ \Illuminate\Support\Str::startsWith($peserta->foto, 'http') ? $peserta->foto : asset($peserta->foto) }}" alt="Foto Profil" class="avatar-img">
                @else
                    <div class="avatar-initial">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
            </div>            <h2 style="font-family:'Outfit',sans-serif; font-size:20px; font-weight:700; color:var(--ink); margin-bottom:4px;">
                {{ $peserta->nama ?? auth()->user()->name }}
            </h2>
            <div style="font-size:13.5px; color:#64748b; font-weight:600; margin-bottom:10px;">
                NISN / NIM / NIP: {{ $peserta->nim ?? $peserta->nisn_nim_nip ?? '-' }}
            </div>

            <span class="iv-badge" style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; font-weight:700; padding:5px 14px; border-radius:20px; font-size:12px;">
                Status: {{ ucfirst($peserta->status ?? 'Aktif / Terdaftar') }}
            </span>

            <button type="button" class="btn-photo-trigger" onclick="openPhotoModal()">
                📷 Ganti Foto
            </button>

            <!-- Ringkasan Informasi Akademik / Magang -->
            <div class="academic-info-box">
                <div style="font-size:13px; font-weight:700; color:#1e293b; margin-bottom:12px; display:flex; align-items:center; gap:6px;">
                    🎓 <span>Informasi Akademik</span>
                </div>

                <div class="academic-item">
                    <div class="academic-label">📘 Program Studi</div>
                    <div class="academic-value">{{ $peserta->program ?? '-' }}</div>
                </div>

                <div class="academic-item">
                    <div class="academic-label">🏛️ Jurusan</div>
                    <div class="academic-value">{{ $peserta->jurusan ?? '-' }}</div>
                </div>

                <div class="academic-item">
                    <div class="academic-label">🏫 Institusi / Universitas</div>
                    <div class="academic-value">{{ $peserta->institusi ?? '-' }}</div>
                </div>

                <div class="academic-item">
                    <div class="academic-label">📅 Angkatan (Tahun Masuk)</div>
                    <div class="academic-value">{{ !empty($peserta->tahun_masuk) ? 'Tahun '.$peserta->tahun_masuk : '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Tampilan Simpan Biodata Tersusun (Saved Profile View) -->
    <div>
        <div class="card-detail">
            <!-- Navigasi Tab Profil -->
            <div class="profile-tabs">
                <button type="button" class="tab-item active" onclick="switchProfileTab('pribadi', this)">
                    👤 Pribadi
                </button>
                <button type="button" class="tab-item" onclick="switchProfileTab('akademik', this)">
                    🎓 Akademik
                </button>
                <button type="button" class="tab-item" onclick="switchProfileTab('keamanan', this)">
                    🔒 Keamanan Akun
                </button>
            </div>

            <!-- Detail Header + Tombol Ubah Data -->
            <div class="detail-header-action">
                <div>
                    <h3 style="font-family:'Outfit',sans-serif; font-size:17px; font-weight:700; color:#0f172a; margin:0;" id="tabTitleHeader">
                        Biodata Diri &amp; Identitas Resmi
                    </h3>
                    <p style="font-size:12px; color:#64748b; margin:2px 0 0 0;">
                        Data tersimpan terverifikasi sistem Inovindo Academy
                    </p>
                </div>

                <button type="button" class="btn-edit-data" id="btnEditProfileTab" onclick="openEditModal()">
                    📝 Ubah Data
                </button>
            </div>

            <!-- Tab 1: Saved View Informasi Pribadi -->
            <div id="viewPribadi">
                <table class="profile-table">
                    <tbody>
                        <tr>
                            <th>Informasi Kelahiran</th>
                            <td>
                                @if(!empty($peserta->tempat_lahir) || !empty($peserta->tanggal_lahir))
                                    <strong style="color:#0f172a; font-size:14px; letter-spacing:.02em;">
                                        {{ !empty($peserta->tempat_lahir) ? strtoupper($peserta->tempat_lahir) : '-' }}
                                    </strong>
                                    &nbsp;&nbsp;|&nbsp;&nbsp;
                                    <span style="color:#475569; font-weight:600;">
                                        📅 {{ $peserta->tanggal_lahir ? $peserta->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                                    </span>
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Agama</th>
                            <td>
                                @if(!empty($peserta->agama))
                                    <strong style="color:#1e293b;">{{ $peserta->agama }}</strong>
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>
                                @if (($peserta->jenis_kelamin ?? '') === 'Perempuan')
                                    <span style="background:#fce7f3; color:#db2777; padding:4px 14px; border-radius:12px; font-weight:700; font-size:12.5px; border:1px solid #fbcfe8; display:inline-flex; align-items:center; gap:4px;">
                                        ♀ Perempuan
                                    </span>
                                @elseif (($peserta->jenis_kelamin ?? '') === 'Laki-laki')
                                    <span style="background:#dbeafe; color:#1d4ed8; padding:4px 14px; border-radius:12px; font-weight:700; font-size:12.5px; border:1px solid #bfdbfe; display:inline-flex; align-items:center; gap:4px;">
                                        ♂ Laki-laki
                                    </span>
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Alamat &amp; Domisili</th>
                            <td>
                                <div class="sub-label">Alamat Asal (Sesuai KTP):</div>
                                <div style="font-weight:600; color:#1e293b; margin-bottom:10px;">
                                    {{ $peserta->alamat_rumah ?? $peserta->alamat ?? '-' }}
                                </div>

                                <div class="sub-label">Domisili Sekarang:</div>
                                <div style="font-weight:600; color:#1e293b;">
                                    {{ $peserta->alamat_kos ?? '-' }}
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>Wilayah</th>
                            <td>
                                @if(!empty($peserta->kota_kabupaten) || !empty($peserta->kota) || !empty($peserta->provinsi))
                                    <strong style="color:#1e293b;">
                                        {{ $peserta->kota_kabupaten ?? $peserta->kota ?? '-' }} {{ !empty($peserta->provinsi) ? '('.$peserta->provinsi.')' : '' }}
                                    </strong>
                                    @if(!empty($peserta->kecamatan))
                                        <div style="font-size:12.5px; color:#64748b;">Kecamatan {{ $peserta->kecamatan }} {{ $peserta->kode_pos ? '(Kode Pos: '.$peserta->kode_pos.')' : '' }}</div>
                                    @endif
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Kontak Pribadi</th>
                            <td>
                                @if(!empty($peserta->no_hp) || !empty($peserta->no_telp))
                                    <div style="display:flex; align-items:center; gap:8px; font-weight:700; color:#0f172a; margin-bottom:4px;">
                                        <span style="color:#059669; font-size:16px;">📞</span>
                                        <span>{{ $peserta->no_hp ?? $peserta->no_telp }}</span>
                                    </div>
                                @else
                                    <div style="color:#94a3b8; margin-bottom:4px;">📞 -</div>
                                @endif
                                <div style="font-size:12.5px; color:#64748b;">
                                    ✉️ Email: <strong>{{ $peserta->email ?? auth()->user()->email }}</strong>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>NISN / NIM / NIP</th>
                            <td>
                                <span style="background:#f1f5f9; border:1px solid #cbd5e1; padding:4px 12px; border-radius:6px; font-family:'Courier New', monospace; font-weight:700; font-size:13.5px; color:#1e293b; letter-spacing:.05em;">
                                    {{ $peserta->nim ?? $peserta->nisn_nim_nip ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tab 2: Saved View Akademik & Magang -->
            <div id="viewAkademik" style="display:none;">
                <table class="profile-table">
                    <tbody>
                        <tr>
                            <th>Institusi / Asal Pendidikan</th>
                            <td><strong style="color:#0f172a;">{{ $peserta->institusi ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <th>Program Studi / Keahlian</th>
                            <td><strong style="color:#0f172a;">{{ $peserta->program ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <th>Jurusan / Departemen</th>
                            <td>{{ $peserta->jurusan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Masuk / Angkatan</th>
                            <td><span class="iv-badge iv-badge-blue">{{ !empty($peserta->tahun_masuk) ? 'Tahun '.$peserta->tahun_masuk : '-' }}</span></td>
                        </tr>
                        <tr>
                            <th>Profesi / Bidang Minat</th>
                            <td>{{ $peserta->profesi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tentang Saya</th>
                            <td>{{ $peserta->tentang_saya ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tab 3: Keamanan Akun & Password -->
            <div id="viewKeamanan" style="display:none; padding:24px;">
                <h4 style="font-size:15px; font-weight:700; color:#1e293b; margin-bottom:16px;">Ubah Password Akun</h4>
                <form action="{{ route('mahasiswa.profil.updatePassword') }}" method="POST" style="max-width:480px;">
                    @csrf
                    <div class="iv-form-group">
                        <label>Password Lama</label>
                        <input type="password" name="password_lama" class="iv-form-control" required>
                    </div>
                    <div class="iv-form-group">
                        <label>Password Baru (Minimal 6 karakter)</label>
                        <input type="password" name="password_baru" class="iv-form-control" required minlength="6">
                    </div>
                    <div class="iv-form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_baru_confirmation" class="iv-form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding:10px 20px; border-radius:8px; font-weight:600;">🔒 Perbarui Password</button>
                </form>
            </div>

        </div>
    </div>

</div>

<!-- Modal 1: Edit Biodata Pribadi -->
<div class="modal-overlay" id="modalEditPribadi">
    <div class="modal-card">
        <div class="modal-head">
            <h3 style="font-family:'Outfit',sans-serif; font-size:18px; font-weight:700; color:#0f172a; margin:0;">
                👤 Edit Biodata Diri &amp; Identitas Resmi
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeEditModal('pribadi')">&times;</button>
        </div>

        <div class="modal-body">
            <form action="{{ route('mahasiswa.profil.update') }}" method="POST">
                @csrf

                <div class="form-grid-2">
                    <div class="iv-form-group">
                        <label>Nama Lengkap <span style="color:#ef4444">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $peserta->nama ?? auth()->user()->name) }}" class="iv-form-control" required>
                    </div>

                    <div class="iv-form-group">
                        <label>NISN / NIM / NIP</label>
                        <input type="text" name="nim" value="{{ old('nim', $peserta->nim ?? $peserta->nisn_nim_nip ?? '') }}" class="iv-form-control" placeholder="Contoh: 2401083010">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="iv-form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $peserta->tempat_lahir ?? '') }}" class="iv-form-control" placeholder="Contoh: Padang Panjang">
                    </div>

                    <div class="iv-form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $peserta->tanggal_lahir?->format('Y-m-d') ?? '') }}" class="iv-form-control">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="iv-form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="iv-form-control">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Perempuan" {{ (old('jenis_kelamin', $peserta->jenis_kelamin ?? '') == 'Perempuan') ? 'selected' : '' }}>Perempuan</option>
                            <option value="Laki-laki" {{ (old('jenis_kelamin', $peserta->jenis_kelamin ?? '') == 'Laki-laki') ? 'selected' : '' }}>Laki-laki</option>
                        </select>
                    </div>

                    <div class="iv-form-group">
                        <label>Agama</label>
                        <select name="agama" class="iv-form-control">
                            <option value="">-- Pilih Agama --</option>
                            <option value="Islam" {{ (old('agama', $peserta->agama ?? '') == 'Islam') ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ (old('agama', $peserta->agama ?? '') == 'Kristen') ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ (old('agama', $peserta->agama ?? '') == 'Katolik') ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ (old('agama', $peserta->agama ?? '') == 'Hindu') ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ (old('agama', $peserta->agama ?? '') == 'Buddha') ? 'selected' : '' }}>Buddha</option>
                        </select>
                    </div>
                </div>

                <div class="iv-form-group">
                    <label>Nomor HP / WhatsApp</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $peserta->no_hp ?? $peserta->no_telp ?? '') }}" class="iv-form-control" placeholder="Contoh: 081234567890">
                </div>

                <div class="iv-form-group">
                    <label>Alamat Rumah (Sesuai KTP)</label>
                    <textarea name="alamat_rumah" class="iv-form-control" rows="2" placeholder="Tuliskan alamat rumah sesuai KTP">{{ old('alamat_rumah', $peserta->alamat_rumah ?? $peserta->alamat ?? '') }}</textarea>
                </div>

                <div class="iv-form-group">
                    <label>Alamat Domisili (Kos / Tempat Tinggal Sekarang)</label>
                    <textarea name="alamat_kos" class="iv-form-control" rows="2" placeholder="Tuliskan alamat domisili / tempat tinggal sekarang">{{ old('alamat_kos', $peserta->alamat_kos ?? '') }}</textarea>
                </div>

                <div class="form-grid-2">
                    <div class="iv-form-group">
                        <label>Kota / Kabupaten</label>
                        <select name="kota_kabupaten" id="select_kota" class="iv-form-control" onchange="handleKotaChange(this.value)">
                            <!-- Dynamic Options -->
                        </select>
                        <input type="text" id="custom_kota_input" name="kota_kabupaten_custom" class="iv-form-control" style="display:none; margin-top:6px;" placeholder="Tuliskan Kota / Kabupaten secara manual...">
                    </div>

                    <div class="iv-form-group">
                        <label>Provinsi</label>
                        <select name="provinsi" id="select_provinsi" class="iv-form-control" onchange="handleProvinsiChange(this.value)">
                            <!-- Dynamic Options -->
                        </select>
                        <input type="text" id="custom_provinsi_input" name="provinsi_custom" class="iv-form-control" style="display:none; margin-top:6px;" placeholder="Tuliskan Provinsi secara manual...">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="iv-form-group">
                        <label>Kecamatan</label>
                        <select name="kecamatan" id="select_kecamatan" class="iv-form-control" onchange="handleKecamatanChange(this.value)">
                            <!-- Dynamic Options -->
                        </select>
                        <input type="text" id="custom_kecamatan_input" name="kecamatan_custom" class="iv-form-control" style="display:none; margin-top:6px;" placeholder="Tuliskan Kecamatan secara manual...">
                    </div>

                    <div class="iv-form-group">
                        <label>Kode Pos</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $peserta->kode_pos ?? '') }}" class="iv-form-control" placeholder="Contoh: 25211">
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn btn-ghost" onclick="closeEditModal('pribadi')">Batal</button>
                    <button type="submit" class="btn btn-primary" style="padding:10px 24px; border-radius:8px; font-weight:700;">
                        💾 Simpan Biodata Pribadi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Edit Informasi Akademik & Magang -->
<div class="modal-overlay" id="modalEditAkademik">
    <div class="modal-card" style="max-width:620px;">
        <div class="modal-head">
            <h3 style="font-family:'Outfit',sans-serif; font-size:18px; font-weight:700; color:#0f172a; margin:0;">
                🎓 Edit Informasi Akademik &amp; Program Magang
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeEditModal('akademik')">&times;</button>
        </div>

        <div class="modal-body">
            <form action="{{ route('mahasiswa.profil.update') }}" method="POST">
                @csrf

                <div class="iv-form-group">
                    <label>Institusi / Asal Pendidikan</label>
                    <input type="text" name="institusi" value="{{ old('institusi', $peserta->institusi ?? '') }}" class="iv-form-control" placeholder="Contoh: Politeknik Negeri Padang / SMKN 1">
                </div>

                <div class="form-grid-2">
                    <div class="iv-form-group">
                        <label>Program Studi / Keahlian</label>
                        <input type="text" name="program" value="{{ old('program', $peserta->program ?? '') }}" class="iv-form-control" placeholder="Contoh: Mobile Development / D-3 Teknik Komputer">
                    </div>

                    <div class="iv-form-group">
                        <label>Jurusan / Departemen</label>
                        @php
                            $jurusanList = [
                                'Teknologi Informasi',
                                'Teknik Informatika',
                                'Sistem Informasi',
                                'Ilmu Komputer',
                                'Rekayasa Perangkat Lunak (RPL)',
                                'Teknik Komputer & Jaringan (TKJ)',
                                'Desain Komunikasi Visual (DKV)',
                                'Multimedia',
                                'Manajemen Informatika',
                                'Sistem Komputer',
                                'Bisnis Digital',
                                'Pemasaran / Digital Marketing',
                                'Administrasi Perkantoran (OTKP)',
                                'Akuntansi & Keuangan',
                                'Teknik Telekomunikasi',
                                'Teknik Elektro',
                                'Teknik Mesin',
                                'Teknik Otomotif',
                            ];
                            $currJurusan = old('jurusan', $peserta->jurusan ?? '');
                            $selectedJurusan = '';
                            $hasMatch = false;
                            if (!empty($currJurusan)) {
                                foreach ($jurusanList as $item) {
                                    if (strcasecmp($currJurusan, $item) === 0 || strcasecmp($currJurusan, 'Jurusan ' . $item) === 0) {
                                        $selectedJurusan = $item;
                                        $hasMatch = true;
                                        break;
                                    }
                                }
                            }
                        @endphp
                        <select name="jurusan" id="select_jurusan" class="iv-form-control" onchange="handleJurusanChange(this.value)">
                            <option value="">-- Pilih Jurusan / Departemen --</option>
                            @foreach ($jurusanList as $jurItem)
                                <option value="{{ $jurItem }}" {{ ($selectedJurusan === $jurItem) ? 'selected' : '' }}>
                                    {{ $jurItem }}
                                </option>
                            @endforeach
                            @if (!empty($currJurusan) && !$hasMatch)
                                <option value="{{ $currJurusan }}" selected>{{ $currJurusan }}</option>
                            @endif
                            <option value="Lainnya" {{ old('jurusan') === 'Lainnya' ? 'selected' : '' }}>-- Lainnya (Ketik Manual) --</option>
                        </select>
                        <div id="custom_jurusan_box" style="display: {{ old('jurusan') === 'Lainnya' ? 'block' : 'none' }}; margin-top: 8px;">
                            <input type="text" id="custom_jurusan_input" name="jurusan_custom" class="iv-form-control" placeholder="Tuliskan nama Jurusan / Departemen..." value="{{ old('jurusan_custom') }}">
                        </div>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="iv-form-group">
                        <label>Tahun Masuk / Angkatan</label>
                        <input type="number" name="tahun_masuk" value="{{ old('tahun_masuk', $peserta->tahun_masuk ?? '') }}" class="iv-form-control" placeholder="Contoh: 2024" min="1990" max="2100">
                    </div>

                    <div class="iv-form-group">
                        <label>Profesi / Bidang Minat</label>
                        <input type="text" name="profesi" value="{{ old('profesi', $peserta->profesi ?? '') }}" class="iv-form-control" placeholder="Contoh: Web Developer / Software Engineer">
                    </div>
                </div>

                <div class="iv-form-group">
                    <label>Tentang Saya</label>
                    <textarea name="tentang_saya" class="iv-form-control" rows="3" placeholder="Tuliskan deskripsi singkat diri dan minat Anda...">{{ old('tentang_saya', $peserta->tentang_saya ?? '') }}</textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn btn-ghost" onclick="closeEditModal('akademik')">Batal</button>
                    <button type="submit" class="btn btn-primary" style="padding:10px 24px; border-radius:8px; font-weight:700;">
                        💾 Simpan Data Akademik
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Upload Foto -->
<div class="modal-overlay" id="modalFoto">
    <div class="modal-card" style="max-width:440px;">
        <div class="modal-head">
            <h3 style="font-family:'Outfit',sans-serif; font-size:16px; font-weight:700; color:#0f172a; margin:0;">
                📷 Perbarui Foto Profil
            </h3>
            <button type="button" class="modal-close-btn" onclick="closePhotoModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form action="{{ route('mahasiswa.profil.updateFoto') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="iv-form-group">
                    <label>Pilih File Foto Profil (Format JPG, PNG, WebP — Maks 5MB)</label>
                    <input type="file" name="foto" class="iv-form-control" accept="image/*" required>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:16px;">
                    <button type="button" class="btn btn-ghost" onclick="closePhotoModal()">Batal</button>
                    <button type="submit" class="btn btn-primary" style="padding:8px 18px; border-radius:8px;">Upload Foto</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const INDONESIA_REGIONS = {
        "Sumatera Barat": {
            "Kota Padang": [
                "Padang Selatan",
                "Padang Barat",
                "Padang Timur",
                "Padang Utara",
                "Kuranji",
                "Koto Tangah",
                "Pauh",
                "Lubuk Begalung",
                "Lubuk Kilangan",
                "Bungus Teluk Kabung",
                "Nanggalo"
            ],
            "Kab. Solok": [
                "Gunung Talang",
                "Lembah Gumanti",
                "Kubung",
                "Pantai Cermin",
                "Bukit Sundi",
                "X Koto Singkarak",
                "X Koto Diatas",
                "Danau Kembar",
                "Hiliran Gumanti",
                "Payung Sekaki",
                "Tigo Lurah",
                "Junjung Sirih"
            ],
            "Kota Bukittinggi": [
                "Guguk Panjang",
                "Mandiangin Koto Selayan",
                "Aur Birugo Tigo Baleh"
            ],
            "Kota Payakumbuh": [
                "Payakumbuh Barat",
                "Payakumbuh Timur",
                "Payakumbuh Utara",
                "Payakumbuh Selatan",
                "Lamposi Tigo Nagari"
            ],
            "Kota Pariaman": [
                "Pariaman Tengah",
                "Pariaman Utara",
                "Pariaman Selatan",
                "Pariaman Timur"
            ],
            "Kota Solok": [
                "Lubuk Sikarah",
                "Tanjung Harapan"
            ],
            "Kota Sawahlunto": [
                "Barangin",
                "Lembah Segar",
                "Silungkang",
                "Talawi"
            ],
            "Kota Padang Panjang": [
                "Padang Panjang Barat",
                "Padang Panjang Timur"
            ],
            "Kab. Pesisir Selatan": [
                "Painan (IV Jurai)",
                "Batang Kapas",
                "Lengayang",
                "Ranah Pesisir",
                "Linggo Sari Baganti",
                "Sutera",
                "Koto XI Tarusan",
                "Bayang"
            ],
            "Kab. Tanah Datar": [
                "Batusangkar (Lima Kaum)",
                "Sungayang",
                "Salimpaung",
                "Rambatan",
                "Batipuh",
                "Pariangan",
                "X Koto"
            ],
            "Kab. Agam": [
                "Lubuk Basung",
                "Banuhampu",
                "IV Koto",
                "Matur",
                "Tilatang Kamang",
                "Sungai Pua",
                "Ampek Angkek"
            ],
            "Kab. Padang Pariaman": [
                "Parit Malintang (Enam Lingkung)",
                "Lubuk Alung",
                "Batang Anai",
                "Nan Sabaris",
                "2x11 Enam Lingkung"
            ],
            "Kab. Pasaman": [
                "Lubuk Sikaping",
                "Bonjol",
                "Panti",
                "Rao"
            ],
            "Kab. Pasaman Barat": [
                "Simpang Ampek (Pasaman)",
                "Kinali",
                "Luhak Nan Duo",
                "Talamau"
            ],
            "Kab. Limapuluh Kota": [
                "Sarilamak (Harau)",
                "Payakumbuh",
                "Luak",
                "Lareh Sago Halaban"
            ],
            "Kab. Sijunjung": [
                "Muaro Sijunjung",
                "Kamang Baru",
                "Tanjung Gadang"
            ],
            "Kab. Dharmasraya": [
                "Pulau Punjung",
                "Koto Baru",
                "Sungai Rumbai"
            ],
            "Kab. Solok Selatan": [
                "Padang Aro (Sangir)",
                "Sungai Pagu",
                "Koto Parik Gadang Diateh"
            ],
            "Kab. Kepulauan Mentawai": [
                "Sipora Selatan",
                "Sipora Utara",
                "Siberut Selatan"
            ]
        },
        "DKI Jakarta": {
            "Jakarta Selatan": ["Kebayoran Baru", "Kebayoran Lama", "Cilandak", "Pasar Minggu", "Setiabudi", "Pancoran", "Tebet", "Jagakarsa"],
            "Jakarta Pusat": ["Gambir", "Tanah Abang", "Menteng", "Senen", "Cempaka Putih", "Kemayoran"],
            "Jakarta Barat": ["Kembangan", "Kebon Jeruk", "Grogol Petamburan", "Cengkareng", "Taman Sari"],
            "Jakarta Timur": ["Jatinegara", "Duren Sawit", "Kramat Jati", "Cipayung", "Ciracas", "Cakung"],
            "Jakarta Utara": ["Penjaringan", "Pademangan", "Tanjung Priok", "Koja", "Kelapa Gading"]
        },
        "Jawa Barat": {
            "Kota Bandung": ["Coblong", "Sukajadi", "Cicendo", "Lengkong", "Sumur Bandung", "Bandung Wetan", "Buahbatu"],
            "Kota Bogor": ["Bogor Tengah", "Bogor Utara", "Bogor Selatan", "Bogor Timur", "Bogor Barat"],
            "Kota Depok": ["Beji", "Pancoran Mas", "Cimanggis", "Sukmajaya", "Sawangan", "Cinere"],
            "Kota Bekasi": ["Bekasi Barat", "Bekasi Timur", "Bekasi Utara", "Bekasi Selatan", "Pondok Gede"]
        },
        "Riau": {
            "Kota Pekanbaru": ["Pekanbaru Kota", "Marpoyan Damai", "Tampan", "Rumbai", "Bukit Raya", "Tenayan Raya"],
            "Kota Dumai": ["Dumai Timur", "Dumai Barat", "Dumai Kota"]
        },
        "Sumatera Utara": {
            "Kota Medan": ["Medan Kota", "Medan Baru", "Medan Helvetia", "Medan Petisah", "Medan Johor", "Medan Tembung"],
            "Kota Binjai": ["Binjai Kota", "Binjai Barat", "Binjai Utara"]
        },
        "Jawa Tengah": {
            "Kota Semarang": ["Semarang Tengah", "Semarang Barat", "Semarang Selatan", "Semarang Utara", "Banyumanik"],
            "Kota Surakarta (Solo)": ["Banjarsari", "Jebres", "Laweyan", "Pasar Kliwon"]
        },
        "Jawa Timur": {
            "Kota Surabaya": ["Tegalsari", "Gubeng", "Wonokromo", "Genteng", "Sukolilo", "Rungkut"],
            "Kota Malang": ["Klojen", "Blimbing", "Lowokwaru", "Sukun"]
        },
        "DI Yogyakarta": {
            "Kota Yogyakarta": ["Danurejan", "Gondomanan", "Jetis", "Kotagede", "Kraton", "Gondokusuman"],
            "Kab. Sleman": ["Depok", "Mlati", "Gamping", "Kalasan", "Ngaglik"]
        },
        "Banten": {
            "Kota Tangerang": ["Tangerang Kota", "Karawaci", "Cipondoh", "Ciledug"],
            "Kota Tangerang Selatan": ["Serpong", "Bintaro (Pondok Aren)", "Ciputat", "Pamulang"]
        }
    };

    let currentProv = "{{ $peserta->provinsi ?? '' }}";
    let currentKota = "{{ $peserta->kota_kabupaten ?? $peserta->kota ?? '' }}";
    let currentKec  = "{{ $peserta->kecamatan ?? '' }}";

    function initLocationDropdowns() {
        const provSelect = document.getElementById('select_provinsi');
        const kotaSelect = document.getElementById('select_kota');
        
        if (!provSelect || !kotaSelect) return;

        // Populate Provinsi
        provSelect.innerHTML = '<option value="">-- Pilih Provinsi --</option>';
        Object.keys(INDONESIA_REGIONS).forEach(prov => {
            const opt = document.createElement('option');
            opt.value = prov;
            opt.textContent = prov;
            if (prov === currentProv) opt.selected = true;
            provSelect.appendChild(opt);
        });
        const optProvCustom = document.createElement('option');
        optProvCustom.value = "__custom__";
        optProvCustom.textContent = "✏️ Lainnya (Ketik Manual...)";
        provSelect.appendChild(optProvCustom);

        // Populate Kota
        populateKotaOptions(currentProv);
        if (currentKota) {
            kotaSelect.value = currentKota;
        }

        // Populate Kecamatan
        populateKecamatanOptions(currentProv, currentKota);
    }

    function populateKotaOptions(selectedProv) {
        const kotaSelect = document.getElementById('select_kota');
        if (!kotaSelect) return;

        kotaSelect.innerHTML = '<option value="">-- Pilih Kota / Kabupaten --</option>';

        if (selectedProv && INDONESIA_REGIONS[selectedProv]) {
            Object.keys(INDONESIA_REGIONS[selectedProv]).forEach(kota => {
                const opt = document.createElement('option');
                opt.value = kota;
                opt.textContent = kota;
                if (kota === currentKota) opt.selected = true;
                kotaSelect.appendChild(opt);
            });
        } else {
            // Show cities across Indonesia
            Object.keys(INDONESIA_REGIONS).forEach(p => {
                Object.keys(INDONESIA_REGIONS[p]).forEach(kota => {
                    const opt = document.createElement('option');
                    opt.value = kota;
                    opt.textContent = `${kota} (${p})`;
                    if (kota === currentKota) opt.selected = true;
                    kotaSelect.appendChild(opt);
                });
            });
        }

        const optKotaCustom = document.createElement('option');
        optKotaCustom.value = "__custom__";
        optKotaCustom.textContent = "✏️ Lainnya (Ketik Manual...)";
        kotaSelect.appendChild(optKotaCustom);
    }

    function populateKecamatanOptions(prov, kota) {
        const kecSelect = document.getElementById('select_kecamatan');
        if (!kecSelect) return;

        kecSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

        let foundList = null;

        if (prov && kota && INDONESIA_REGIONS[prov] && INDONESIA_REGIONS[prov][kota]) {
            foundList = INDONESIA_REGIONS[prov][kota];
        } else if (kota) {
            // Search across provinces for this city
            Object.keys(INDONESIA_REGIONS).forEach(p => {
                if (INDONESIA_REGIONS[p][kota]) {
                    foundList = INDONESIA_REGIONS[p][kota];
                }
            });
        }

        if (foundList) {
            foundList.forEach(kec => {
                const opt = document.createElement('option');
                opt.value = kec;
                opt.textContent = kec;
                if (kec === currentKec) opt.selected = true;
                kecSelect.appendChild(opt);
            });
        }

        const optKecCustom = document.createElement('option');
        optKecCustom.value = "__custom__";
        optKecCustom.textContent = "✏️ Lainnya (Ketik Manual...)";
        kecSelect.appendChild(optKecCustom);

        if (currentKec) {
            kecSelect.value = currentKec;
        }
    }

    function handleKotaChange(kotaVal) {
        const customInput = document.getElementById('custom_kota_input');
        if (kotaVal === '__custom__') {
            if (customInput) customInput.style.display = 'block';
            return;
        } else {
            if (customInput) customInput.style.display = 'none';
        }

        // Auto-detect & sync Provinsi for the selected Kota!
        let foundProv = null;
        Object.keys(INDONESIA_REGIONS).forEach(p => {
            if (INDONESIA_REGIONS[p][kotaVal]) {
                foundProv = p;
            }
        });

        if (foundProv) {
            currentProv = foundProv;
            const provSelect = document.getElementById('select_provinsi');
            if (provSelect) provSelect.value = foundProv;
        }

        currentKota = kotaVal;
        populateKecamatanOptions(currentProv, currentKota);
    }

    function handleProvinsiChange(provVal) {
        const customInput = document.getElementById('custom_provinsi_input');
        if (provVal === '__custom__') {
            if (customInput) customInput.style.display = 'block';
            return;
        } else {
            if (customInput) customInput.style.display = 'none';
        }

        currentProv = provVal;
        populateKotaOptions(provVal);
        populateKecamatanOptions(provVal, currentKota);
    }

    function handleKecamatanChange(kecVal) {
        const customInput = document.getElementById('custom_kecamatan_input');
        if (kecVal === '__custom__') {
            if (customInput) customInput.style.display = 'block';
        } else {
            if (customInput) customInput.style.display = 'none';
        }
        currentKec = kecVal;
    }

    let activeTabName = 'pribadi';

    function switchProfileTab(tabName, btn) {
        document.querySelectorAll('.tab-item').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');

        document.getElementById('viewPribadi').style.display = 'none';
        document.getElementById('viewAkademik').style.display = 'none';
        document.getElementById('viewKeamanan').style.display = 'none';

        const headerTitle = document.getElementById('tabTitleHeader');
        const editBtn = document.getElementById('btnEditProfileTab');

        activeTabName = tabName;

        if (tabName === 'pribadi') {
            document.getElementById('viewPribadi').style.display = 'block';
            if (headerTitle) headerTitle.textContent = 'Biodata Diri & Identitas Resmi';
            if (editBtn) editBtn.style.display = 'inline-flex';
        } else if (tabName === 'akademik') {
            document.getElementById('viewAkademik').style.display = 'block';
            if (headerTitle) headerTitle.textContent = 'Informasi Akademik & Program Magang';
            if (editBtn) editBtn.style.display = 'inline-flex';
        } else if (tabName === 'keamanan') {
            document.getElementById('viewKeamanan').style.display = 'block';
            if (headerTitle) headerTitle.textContent = 'Pengaturan Keamanan & Password Akun';
            if (editBtn) editBtn.style.display = 'none';
        }
    }

    function openEditModal() {
        closeAllEditModals();
        if (activeTabName === 'pribadi') {
            const m = document.getElementById('modalEditPribadi');
            if (m) m.classList.add('active');
            initLocationDropdowns();
        } else if (activeTabName === 'akademik') {
            const m = document.getElementById('modalEditAkademik');
            if (m) m.classList.add('active');
        }
    }

    function closeEditModal(tab) {
        if (!tab || tab === 'pribadi') {
            const m = document.getElementById('modalEditPribadi');
            if (m) m.classList.remove('active');
        }
        if (!tab || tab === 'akademik') {
            const m = document.getElementById('modalEditAkademik');
            if (m) m.classList.remove('active');
        }
    }

    function closeAllEditModals() {
        closeEditModal('pribadi');
        closeEditModal('akademik');
    }

    function openPhotoModal() {
        document.getElementById('modalFoto').classList.active ? null : document.getElementById('modalFoto').classList.add('active');
    }

    function handleJurusanChange(val) {
        const box = document.getElementById('custom_jurusan_box');
        const inp = document.getElementById('custom_jurusan_input');
        if (!box) return;
        if (val === 'Lainnya') {
            box.style.display = 'block';
            if (inp) {
                inp.required = true;
                inp.focus();
            }
        } else {
            box.style.display = 'none';
            if (inp) {
                inp.required = false;
            }
        }
    }

    function closePhotoModal() {
        document.getElementById('modalFoto').classList.remove('active');
    }

    document.addEventListener('DOMContentLoaded', function() {
        initLocationDropdowns();
    });
</script>
@endpush
