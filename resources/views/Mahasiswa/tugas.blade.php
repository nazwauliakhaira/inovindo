@extends('layouts.app')

@section('title', 'Manajemen Tugas & Progress Pekerjaan')
@section('subtitle', 'Laporkan target proyek harian mandiri kamu dan lihat evaluasi penilaian dari mentor')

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
        padding: 16px 18px;
        box-shadow: var(--shadow);
        position: relative;
        overflow: hidden;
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
        font-size: 26px;
        font-weight: 700;
        line-height: 1;
        margin-top: 6px;
    }

    .task-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        padding: 20px;
        margin-bottom: 18px;
        box-shadow: var(--shadow-sm);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .task-card:hover {
        box-shadow: var(--shadow);
    }
    .task-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--line);
        padding-bottom: 12px;
    }
    .task-title {
        font-size: 16.5px;
        font-weight: 700;
        color: var(--text-main);
    }
    .task-desc {
        font-size: 13.5px;
        color: var(--ink);
        line-height: 1.6;
        margin-bottom: 16px;
        white-space: pre-line;
    }
    .task-footer {
        background: #f8faf8;
        padding: 14px 18px;
        border-radius: var(--radius);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid var(--line);
        flex-wrap: wrap;
        gap: 12px;
    }
    .revision-box {
        background: #fef2f2;
        border: 1px solid #fca5a5;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: var(--radius);
        margin-top: 14px;
        font-size: 13px;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(7, 25, 20, 0.6);
        backdrop-filter: blur(8px);
        z-index: 100;
        overflow-y: auto;
        padding: 40px 20px;
    }

    .modal-dialog {
        background: #ffffff;
        border-radius: var(--radius-xl);
        max-width: 560px;
        width: 100%;
        margin: 30px auto;
        padding: 26px;
        box-shadow: 0 24px 48px -12px rgba(7, 25, 20, 0.25);
        border: 1px solid var(--line);
    }

    @media (max-width: 900px) {
        .metric-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

<!-- Metric Cards -->
<div class="metric-grid">
    <div class="metric-card metric-accent-emerald">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Tugas Selesai / Dinilai</div>
        <div class="metric-val" style="color:var(--jade);">{{ $totalSelesai }} <span style="font-size:13px; font-weight:500;">/ {{ $totalTugas }}</span></div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Disetujui oleh mentor</div>
    </div>

    <div class="metric-card metric-accent-blue">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Menunggu Review</div>
        <div class="metric-val" style="color:#0284c7;">{{ $totalMenunggu }}</div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Dalam pemeriksaan mentor</div>
    </div>

    <div class="metric-card metric-accent-danger">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Perlu Revisi</div>
        <div class="metric-val" style="color:var(--danger);">{{ $totalRevisi }}</div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Butuh perbaikan kerja</div>
    </div>

    <div class="metric-card metric-accent-gold">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Rata-rata Skor Tugas</div>
        <div class="metric-val" style="color:var(--gold);">{{ $avgNilai }} <span style="font-size:13px; color:var(--muted);">/ 100</span></div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Bobot 30% performa</div>
    </div>
</div>

<!-- Header Action -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <div>
        <h2 style="font-size:19px;">Target Pekerjaan &amp; Penilaian Tugas</h2>
        <p class="lead" style="font-size:12.5px; margin-top:2px;">Laporkan hasil pembuatan modul / desain hari ini atau selesaikan tugas dari mentor.</p>
    </div>

    <button type="button" class="btn" onclick="document.getElementById('modalBuatMandiri').style.display='block'" style="font-weight:700;">
        ✨ + Laporkan Pekerjaan Hari Ini
    </button>
</div>

<!-- Task Cards List -->
@forelse ($tugas as $t)
    <div class="task-card">
        <div class="task-header">
            <div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <span class="task-title">{{ $t->judul_tugas }}</span>
                    @if ($t->tipe_pengajuan === 'mandiri')
                        <span class="iv-badge iv-badge-blue" style="font-size:10px;">Mandiri Peserta</span>
                    @else
                        <span class="iv-badge" style="background:#e0e7ff; color:#3730a3; font-size:10px;">Instruksi Mentor</span>
                    @endif
                </div>
                <div style="font-size:12px; color:var(--muted); margin-top:6px; display:flex; gap:14px; flex-wrap:wrap;">
                    <div>📅 Dibuat: <strong>{{ \Carbon\Carbon::parse($t->created_at)->locale('id')->translatedFormat('l, d M Y H:i') }} WIB</strong></div>
                    @if ($t->deadline)
                        @php
                            $isOverdue = now()->gt($t->deadline) && $t->status !== 'selesai';
                        @endphp
                        <div style="color:{{ $isOverdue ? '#dc2626' : '#d97706' }}; font-weight:700;">
                            ⏰ Deadline: <strong>{{ $t->deadline->locale('id')->translatedFormat('l, d M Y H:i') }} WIB</strong>
                            @if ($isOverdue)
                                <span class="iv-badge iv-badge-danger" style="font-size:9.5px; padding:2px 6px; margin-left:4px;">Terlewat</span>
                            @endif
                        </div>
                    @endif
                    @if ($t->dikumpulkan_at)
                        <div style="color:#059669; font-weight:700;">
                            📤 Dikumpulkan: <strong>{{ $t->dikumpulkan_at->locale('id')->translatedFormat('l, d M Y H:i') }} WIB</strong>
                        </div>
                    @endif
                </div>
            </div>

            <div>
                @if($t->status === 'selesai')
                    <span class="iv-badge iv-badge-green" style="font-size:12.5px; padding:6px 12px; font-weight:700;">✔ Selesai (Nilai: {{ $t->nilai }}/100)</span>
                @elseif($t->status === 'revisi')
                    <span class="iv-badge iv-badge-danger" style="font-size:12.5px; padding:6px 12px; font-weight:700;">⚠️ Perlu Revisi</span>
                @elseif($t->status === 'menunggu_review' || $t->status === 'dikerjakan')
                    <span class="iv-badge iv-badge-blue" style="font-size:12.5px; padding:6px 12px; font-weight:700;">⏳ Menunggu Review Mentor</span>
                @else
                    <span class="iv-badge iv-badge-warn" style="font-size:12.5px; padding:6px 12px;">🟡 Instruksi Baru</span>
                @endif
            </div>
        </div>

        <div class="task-desc">
            {{ $t->deskripsi }}
        </div>

        @if ($t->status === 'revisi' && $t->catatan_revisi)
            <div class="revision-box">
                <strong style="font-size:13.5px; display:block; margin-bottom:4px;">📌 Catatan Revisi dari Mentor:</strong>
                <div style="line-height:1.5;">{{ $t->catatan_revisi }}</div>
                <div style="margin-top:10px;">
                    <button type="button" class="btn btn-sm" style="background:#b91c1c; color:#fff;" onclick="bukaModalRevisi({{ $t->id }}, '{{ addslashes($t->judul_tugas) }}', '{{ addslashes($t->link_hasil ?? '') }}')">
                        ✍️ Kirim Ulang Hasil Revisi
                    </button>
                </div>
            </div>
        @endif

        @if($t->status === 'diberikan')
            <div style="border-top:1px dashed var(--line); padding-top:16px; margin-top:16px;">
                <form method="POST" action="{{ route('mahasiswa.tugas.submit', $t->id) }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:10px;">
                    @csrf
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <input type="url" name="link_hasil" placeholder="Link hasil (Google Drive / GitHub / Figma)" class="iv-input">
                        <input type="file" name="berkas_hasil" accept=".pdf,.zip,.rar,.doc,.docx,.png,.jpg,.jpeg" class="iv-input">
                    </div>
                    <button type="submit" class="btn btn-sm" style="align-self:flex-end;">🚀 Kumpulkan Pekerjaan</button>
                </form>
            </div>
        @else
            <div class="task-footer">
                <div>
                    <div style="font-size:11.5px; color:var(--muted); margin-bottom:4px;">Link &amp; Berkas Hasil Pekerjaan:</div>
                    <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
                        @if($t->link_hasil)
                            <a href="{{ $t->link_hasil }}" target="_blank" class="iv-badge iv-badge-blue" style="text-decoration:none;">
                                🔗 Buka Link Project ↗
                            </a>
                        @endif

                        @if($t->berkas_hasil)
                            <a href="{{ asset('storage/' . $t->berkas_hasil) }}" target="_blank" class="iv-badge iv-badge-green" style="text-decoration:none;">
                                📦 Unduh Berkas Attachment ↗
                            </a>
                        @endif

                        @if(!$t->link_hasil && !$t->berkas_hasil)
                            <span style="font-size:12px; color:var(--muted);">-</span>
                        @endif
                    </div>
                </div>

                @if($t->status === 'selesai')
                    <div style="text-align:right;">
                        <div style="font-family:'Outfit',sans-serif; font-size:18px; font-weight:800; color:var(--jade);">
                            Nilai: {{ $t->nilai }} <span style="font-size:12px; color:var(--muted);">/ 100</span>
                        </div>
                        @if($t->catatan_mentor)
                            <div style="font-size:12px; color:var(--muted); margin-top:3px; max-width:260px;">
                                💬 <em>"{{ $t->catatan_mentor }}"</em>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:14px; border-top:1px dashed var(--line); padding-top:10px; flex-wrap:wrap; gap:8px;">
                <div style="font-size:11.5px; color:var(--muted);">
                    ⚡ Opsi Laporan Saya:
                </div>
                <div style="display:flex; gap:8px;">
                    <button type="button" class="btn btn-sm btn-ghost" style="border:1px solid var(--line);"
                        onclick="bukaModalEdit({{ $t->id }}, '{{ addslashes($t->judul_tugas) }}', '{{ addslashes($t->deskripsi) }}', '{{ addslashes($t->link_hasil ?? '') }}')">
                        ✏️ Edit Laporan
                    </button>
                    <form action="{{ route('mahasiswa.tugas.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan tugas ini?');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@empty
    <div class="card" style="text-align:center; padding:40px 20px;">
        <div style="font-size:42px; margin-bottom:12px;">📁</div>
        <h3 style="font-size:17px; font-weight:700; color:var(--ink); margin-bottom:4px;">Belum Ada Progress Pekerjaan / Tugas</h3>
        <p style="font-size:13px; color:var(--muted); max-width:480px; margin:0 auto 16px;">
            Ayo laporkan target pekerjaan yang sedang kamu buat hari ini (seperti membuat dashboard, slicing UI, desain Figma, atau integrasi API) agar dapat diperiksa dan dinilai oleh mentor.
        </p>
        <button type="button" class="btn btn-sm" onclick="document.getElementById('modalBuatMandiri').style.display='block'">
            ✨ Laporkan Pekerjaan Hari Ini Sekarang
        </button>
    </div>
@endforelse

<!-- Modal Buat Pekerjaan Mandiri Hari Ini -->
<div id="modalBuatMandiri" class="modal-overlay">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h3 style="font-family:'Outfit',sans-serif; font-size:19px; font-weight:700; color:var(--ink); margin:0;">
                ✨ Laporkan Target / Pekerjaan Hari Ini
            </h3>
            <button type="button" onclick="document.getElementById('modalBuatMandiri').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <form method="POST" action="{{ route('mahasiswa.tugas.mandiri.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="iv-form-group">
                <label for="judul_tugas">Judul / Target Pekerjaan Hari Ini <span style="color:var(--danger)">*</span></label>
                <input type="text" name="judul_tugas" id="judul_tugas" required class="iv-input" value="{{ old('judul_tugas') }}" placeholder="Misal: Membuat Dashboard Admin & Slicing UI Geofencing">
            </div>

            <div class="iv-form-group">
                <label for="deskripsi">Penjelasan Progres &amp; Fitur yang Dibuat <span style="color:var(--danger)">*</span></label>
                <textarea name="deskripsi" id="deskripsi" rows="4" required class="iv-input" placeholder="Tuliskan rincian pengerjaan fitur, halaman, atau komponen yang telah diselesaikan...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="iv-form-group">
                <label for="link_hasil">Link Project / Figma / Repository / Google Drive (Opsional)</label>
                <input type="text" name="link_hasil" id="link_hasil" class="iv-input" value="{{ old('link_hasil') }}" placeholder="github.com/username/project atau link Figma/Drive">
                <div style="font-size:11px; color:var(--muted); margin-top:3px;">Bisa menggunakan format github.com, drive.google.com, atau figma.com (protokol https:// akan otomatis ditambahkan).</div>
            </div>

            <div class="iv-form-group">
                <label for="berkas_hasil">Upload File Berkas / Tangkapan Layar / ZIP (Opsional)</label>
                <input type="file" name="berkas_hasil" id="berkas_hasil" accept=".pdf,.zip,.rar,.doc,.docx,.png,.jpg,.jpeg" class="iv-input">
                <div style="font-size:11px; color:var(--muted); margin-top:3px;">Format: PDF, ZIP, RAR, PNG, JPG (Maks 15MB)</div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalBuatMandiri').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm" style="font-weight:700;">🚀 Kirim Hasil Pekerjaan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kirim Ulang Revisi -->
<div id="modalRevisi" class="modal-overlay">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h3 style="font-family:'Outfit',sans-serif; font-size:19px; font-weight:700; color:var(--ink); margin:0;">
                ✍️ Kirim Ulang Perbaikan Hasil Revisi
            </h3>
            <button type="button" onclick="document.getElementById('modalRevisi').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <form id="formRevisi" method="POST" action="" enctype="multipart/form-data">
            @csrf

            <div style="background:#fef2f2; padding:12px; border-radius:8px; border:1px solid #fca5a5; margin-bottom:16px;">
                <strong style="font-size:13px; color:#991b1b;" id="modalJudulTugasRevisi">Judul Tugas</strong>
            </div>

            <div class="iv-form-group">
                <label for="link_hasil_revisi">Update Link Project / Hasil Baru</label>
                <input type="text" name="link_hasil" id="link_hasil_revisi" class="iv-input" placeholder="github.com/... atau link Drive/Figma baru">
            </div>

            <div class="iv-form-group">
                <label for="berkas_hasil_revisi">Upload File / Screenshot Perbaikan Baru</label>
                <input type="file" name="berkas_hasil" id="berkas_hasil_revisi" accept=".pdf,.zip,.rar,.doc,.docx,.png,.jpg,.jpeg" class="iv-input">
            </div>

            <div class="iv-form-group">
                <label for="catatan_perbaikan">Catatan Perbaikan dari Kamu</label>
                <textarea name="catatan_perbaikan" id="catatan_perbaikan" rows="3" class="iv-input" placeholder="Tuliskan poin perbaikan yang sudah kamu perbaiki sesuai arahan mentor..."></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalRevisi').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm" style="background:#b91c1c; color:#fff; font-weight:700;">🚀 Kirim Ulang Hasil Revisi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Laporan Pekerjaan -->
<div id="modalEditTugas" class="modal-overlay">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h3 style="font-family:'Outfit',sans-serif; font-size:19px; font-weight:700; color:var(--ink); margin:0;">
                ✏️ Edit Laporan Pekerjaan
            </h3>
            <button type="button" onclick="document.getElementById('modalEditTugas').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <form id="formEditTugas" method="POST" action="" enctype="multipart/form-data">
            @csrf

            <div class="iv-form-group">
                <label for="edit_judul_tugas">Judul / Target Pekerjaan <span style="color:var(--danger)">*</span></label>
                <input type="text" name="judul_tugas" id="edit_judul_tugas" required class="iv-input">
            </div>

            <div class="iv-form-group">
                <label for="edit_deskripsi">Penjelasan Progres &amp; Fitur yang Dibuat <span style="color:var(--danger)">*</span></label>
                <textarea name="deskripsi" id="edit_deskripsi" rows="4" required class="iv-input"></textarea>
            </div>

            <div class="iv-form-group">
                <label for="edit_link_hasil">Link Project / Figma / Repository / Google Drive (Opsional)</label>
                <input type="text" name="link_hasil" id="edit_link_hasil" class="iv-input" placeholder="github.com/... atau link Drive/Figma">
            </div>

            <div class="iv-form-group">
                <label for="edit_berkas_hasil">Ganti File Berkas / Attachment (Opsional)</label>
                <input type="file" name="berkas_hasil" id="edit_berkas_hasil" accept=".pdf,.zip,.rar,.doc,.docx,.png,.jpg,.jpeg" class="iv-input">
                <div style="font-size:11px; color:var(--muted); margin-top:3px;">Biarkan kosong jika tidak ingin mengganti berkas yang sudah ada.</div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalEditTugas').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm" style="font-weight:700;">💾 Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function bukaModalRevisi(id, judul, linkHasil) {
        document.getElementById('modalJudulTugasRevisi').innerText = judul;
        document.getElementById('link_hasil_revisi').value = linkHasil || '';
        document.getElementById('formRevisi').action = '/peserta-magang/tugas/' + id + '/revisi';
        document.getElementById('modalRevisi').style.display = 'block';
    }

    function bukaModalEdit(id, judul, deskripsi, linkHasil) {
        document.getElementById('edit_judul_tugas').value = judul || '';
        document.getElementById('edit_deskripsi').value = deskripsi || '';
        document.getElementById('edit_link_hasil').value = linkHasil || '';
        document.getElementById('formEditTugas').action = '/peserta-magang/tugas/' + id + '/update';
        document.getElementById('modalEditTugas').style.display = 'block';
    }

    @if ($errors->any())
        document.addEventListener("DOMContentLoaded", function() {
            var modal = document.getElementById('modalBuatMandiri');
            if (modal) modal.style.display = 'block';
        });
    @endif
</script>
@endpush
