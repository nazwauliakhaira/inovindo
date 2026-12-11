@extends('layouts.app')

@section('title', $peserta->exists ? 'Edit Peserta Magang' : 'Pendaftaran Peserta Magang')
@section('subtitle', 'Lengkapi biodata dan informasi penempatan divisi magang')

@section('content')

<div style="max-width:800px; margin:0 auto;">
    <div class="card">
        <div class="card-head">
            <h2>{{ $peserta->exists ? 'Perbarui Data Peserta: ' . $peserta->nama : 'Formulir Pendaftaran Peserta Baru' }}</h2>
            <a href="{{ route('admin.peserta.index') }}" class="btn btn-sm btn-ghost">← Kembali</a>
        </div>

        @if ($errors->any())
            <div style="background:#fee2e2; border:1px solid #fca5a5; color:#b91c1c; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
                <strong>Gagal menyimpan data! Silakan periksa bidang berikut:</strong>
                <ul style="margin-top:6px; margin-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $peserta->exists ? route('admin.peserta.update', $peserta) : route('admin.peserta.store') }}">
            @csrf
            @if ($peserta->exists)
                @method('PUT')
            @endif

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label for="nama">Nama Lengkap <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama" id="nama" required value="{{ old('nama', $peserta->nama) }}" class="iv-input" placeholder="Misal: Ahmad Zaki">
                </div>

                <div class="iv-form-group">
                    <label for="email">Alamat Email <span style="color:var(--danger)">*</span></label>
                    <input type="email" name="email" id="email" required value="{{ old('email', $peserta->email) }}" {{ $peserta->exists ? 'readonly' : '' }} class="iv-input" placeholder="zaki@example.com">
                </div>
            </div>

            @if (!$peserta->exists)
                <div class="iv-form-group">
                    <label for="password">Kata Sandi Akun <span style="color:var(--danger)">*</span></label>
                    <div style="position: relative; width: 100%;">
                        <input type="password" name="password" id="password" required minlength="6" class="iv-input" style="padding-right: 40px;" placeholder="Minimal 6 karakter">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" title="Lihat / Sembunyikan Kata Sandi" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #64748b; padding: 4px; display: flex; align-items: center; justify-content: center; z-index: 5;">
                            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-closed" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                        </button>
                    </div>
                </div>
            @endif

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label for="institusi">Institusi / Universitas / Sekolah</label>
                    <input type="text" name="institusi" id="institusi" value="{{ old('institusi', $peserta->institusi) }}" class="iv-input" placeholder="Universitas Andalas">
                </div>

                <div class="iv-form-group">
                    <label for="program">Divisi / Program Magang</label>
                    <select name="program" id="program" class="iv-input">
                        @foreach (['Web Development', 'UI/UX Design', 'Digital Marketing', 'Multimedia & Video', 'Android Development', 'Teknik Jaringan'] as $prog)
                            <option value="{{ $prog }}" {{ old('program', $peserta->program) === $prog ? 'selected' : '' }}>{{ $prog }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label for="no_hp">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $peserta->no_hp) }}" class="iv-input" placeholder="08123456789">
                </div>

                <div class="iv-form-group">
                    <label for="role">Hak Akses / Role Pengguna</label>
                    <select name="role" id="role" class="iv-input">
                        <option value="mahasiswa" {{ old('role', $peserta->user->role ?? 'mahasiswa') === 'mahasiswa' ? 'selected' : '' }}>Peserta Magang (Mahasiswa/Siswa)</option>
                        <option value="admin" {{ old('role', $peserta->user->role ?? '') === 'admin' ? 'selected' : '' }}>Administrator / Mentor HRD</option>
                    </select>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label for="status">Status Magang</label>
                    <select name="status" id="status" class="iv-input">
                        <option value="aktif" {{ old('status', $peserta->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="selesai" {{ old('status', $peserta->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="nonaktif" {{ old('status', $peserta->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="iv-form-group">
                    <label for="no_hp">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $peserta->no_hp ?? $peserta->no_telp) }}" class="iv-input" placeholder="08123456789">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label for="periode_mulai">Tanggal Mulai Magang</label>
                    <input type="date" name="periode_mulai" id="periode_mulai" value="{{ old('periode_mulai', $peserta->periode_mulai?->format('Y-m-d')) }}" class="iv-input">
                </div>

                <div class="iv-form-group">
                    <label for="periode_selesai">Tanggal Selesai Magang</label>
                    <input type="date" name="periode_selesai" id="periode_selesai" value="{{ old('periode_selesai', $peserta->periode_selesai?->format('Y-m-d')) }}" class="iv-input">
                </div>
            </div>

            @if($peserta->exists)
                <div style="margin-top:24px; padding-top:20px; border-top:1px solid #E2E8F0;">
                    <h3 style="font-size:15px; font-weight:700; margin-bottom:12px; color:var(--text-main);">Verifikasi Berkas &amp; Status Pengajuan HRD</h3>
                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div class="iv-form-group">
                            <label for="status_pengajuan">Status Tahapan Pengajuan</label>
                            <select name="status_pengajuan" id="status_pengajuan" class="iv-input">
                                <option value="Belum Lengkap" {{ old('status_pengajuan', $peserta->status_pengajuan) === 'Belum Lengkap' ? 'selected' : '' }}>Belum Lengkap</option>
                                <option value="Diproses" {{ old('status_pengajuan', $peserta->status_pengajuan) === 'Diproses' ? 'selected' : '' }}>Diproses (Verifikasi HRD)</option>
                                <option value="Diterima" {{ old('status_pengajuan', $peserta->status_pengajuan) === 'Diterima' ? 'selected' : '' }}>Diterima &amp; Penempatan</option>
                                <option value="Ditolak" {{ old('status_pengajuan', $peserta->status_pengajuan) === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="iv-form-group">
                            <label for="wawancara_at">Jadwal Wawancara Divisi</label>
                            <input type="datetime-local" name="wawancara_at" id="wawancara_at" value="{{ old('wawancara_at', $peserta->wawancara_at ? \Carbon\Carbon::parse($peserta->wawancara_at)->format('Y-m-d\TH:i') : '') }}" class="iv-input">
                        </div>
                    </div>

                    <div class="iv-form-group">
                        <label for="catatan_hrd">Catatan / Feedback HRD untuk Peserta</label>
                        <textarea name="catatan_hrd" id="catatan_hrd" class="iv-input" rows="2" placeholder="Tuliskan catatan revisi berkas atau instruksi wawancara...">{{ old('catatan_hrd', $peserta->catatan_hrd) }}</textarea>
                    </div>

                    <div style="background:#F8FAFC; padding:16px; border-radius:8px; border:1px solid #E2E8F0; margin-bottom:16px;">
                        <strong style="font-size:13px; display:block; margin-bottom:10px;">Berkas Permohonan Terunggah:</strong>
                        <div style="display:flex; flex-wrap:wrap; gap:12px;">
                            @if($peserta->surat_pengantar)
                                <a href="{{ asset('storage/' . $peserta->surat_pengantar) }}" target="_blank" class="iv-badge iv-badge-blue" style="text-decoration:none;">📄 Surat Pengantar Kampus ↗</a>
                            @else
                                <span style="font-size:12px; color:#94A3B8;">Surat Pengantar: Belum diunggah</span>
                            @endif

                            @if($peserta->transkrip_nilai)
                                <a href="{{ asset('storage/' . $peserta->transkrip_nilai) }}" target="_blank" class="iv-badge iv-badge-blue" style="text-decoration:none;">📊 Transkrip Nilai ↗</a>
                            @endif

                            @if($peserta->berkas_pendukung)
                                <a href="{{ asset('storage/' . $peserta->berkas_pendukung) }}" target="_blank" class="iv-badge iv-badge-blue" style="text-decoration:none;">📦 Berkas Pendukung ↗</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
                <a href="{{ route('admin.peserta.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn">💾 Simpan Data Peserta</button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const openIcon = btn.querySelector('.eye-open');
        const closedIcon = btn.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            if (openIcon) openIcon.style.display = 'none';
            if (closedIcon) closedIcon.style.display = 'inline-block';
        } else {
            input.type = 'password';
            if (openIcon) openIcon.style.display = 'inline-block';
            if (closedIcon) closedIcon.style.display = 'none';
        }
    }
</script>

@endsection
