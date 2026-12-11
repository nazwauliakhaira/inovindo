@extends('layouts.app')

@section('title', 'Manajemen Penilaian Tugas & Project')
@section('subtitle', 'Evaluasi hasil pekerjaan mandiri peserta magang, berikan penilaian, dan instruksi revisi')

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
    <div class="metric-card metric-accent-blue">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Menunggu Review / Nilai</div>
        <div class="metric-val" style="color:#0284c7;">{{ $totalMenungguReview }} <span style="font-size:13px; font-weight:500;">tugas</span></div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Memerlukan pemeriksaan mentor</div>
    </div>

    <div class="metric-card metric-accent-danger">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Dalam Perbaikan Revisi</div>
        <div class="metric-val" style="color:var(--danger);">{{ $totalPerluRevisi }} <span style="font-size:13px; font-weight:500;">tugas</span></div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Menunggu unggah ulang peserta</div>
    </div>

    <div class="metric-card metric-accent-emerald">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Selesai &amp; Dinilai</div>
        <div class="metric-val" style="color:var(--jade);">{{ $totalSelesai }} <span style="font-size:13px; font-weight:500;">tugas</span></div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Terakumulasi di skor performa</div>
    </div>

    <div class="metric-card metric-accent-gold">
        <div style="font-size:12px; color:var(--muted); font-weight:600;">Total Laporan Tugas</div>
        <div class="metric-val" style="color:var(--gold);">{{ $totalTugas }}</div>
        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Mandiri &amp; instruksi mentor</div>
    </div>
</div>

<!-- Action Bar & Filter -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <!-- Form Pencarian & Filter -->
    <form method="GET" action="{{ route('admin.tugas.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama peserta, tugas..." class="iv-input" style="width:240px;">

        <select name="status" class="iv-input" style="width:auto;" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="menunggu_review" {{ request('status') === 'menunggu_review' ? 'selected' : '' }}>🔵 Menunggu Review</option>
            <option value="revisi" {{ request('status') === 'revisi' ? 'selected' : '' }}>🔴 Perlu Revisi</option>
            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>🟢 Selesai</option>
            <option value="diberikan" {{ request('status') === 'diberikan' ? 'selected' : '' }}>🟡 Belum Dikerjakan</option>
        </select>

        <select name="tipe_pengajuan" class="iv-input" style="width:auto;" onchange="this.form.submit()">
            <option value="">Semua Tipe</option>
            <option value="mandiri" {{ request('tipe_pengajuan') === 'mandiri' ? 'selected' : '' }}>✨ Mandiri Peserta</option>
            <option value="instruksi_mentor" {{ request('tipe_pengajuan') === 'instruksi_mentor' ? 'selected' : '' }}>📘 Instruksi Mentor</option>
        </select>

        <button type="submit" class="btn btn-sm">Filter</button>
        @if (request()->hasAny(['q', 'status', 'tipe_pengajuan', 'user_id']))
            <a href="{{ route('admin.tugas.index') }}" class="btn btn-sm btn-ghost">Reset</a>
        @endif
    </form>

    <button type="button" class="btn btn-sm" onclick="document.getElementById('modalTugas').style.display='block'">
        + Berikan Tugas Baru
    </button>
</div>

<div class="card">
    <div class="card-head">
        <div>
            <h2>Daftar Laporan Tugas &amp; Progress Peserta</h2>
            <p style="font-size:12px; color:var(--muted); margin-top:2px;">Penilaian berkala untuk perhitungan skor performa tugas (bobot 30%)</p>
        </div>
        <span class="tag gold">{{ $tugas->total() }} Rekaman</span>
    </div>

    @if ($tugas->isEmpty())
        <div class="empty">
            <strong>Tidak Ada Laporan Tugas Ditemukan</strong>
            Silakan ganti filter atau beri tugas baru ke peserta magang.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Peserta Magang</th>
                        <th>Judul &amp; Tipe Pekerjaan</th>
                        <th>Status</th>
                        <th>Hasil &amp; Attachment</th>
                        <th>Nilai &amp; Catatan Mentor</th>
                        <th style="text-align:right;">Aksi Penilaian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tugas as $t)
                        @php
                            $userFoto = $t->user->pesertaMagang->foto ?? null;
                            $fotoUrl = !empty($userFoto) ? (\Illuminate\Support\Str::startsWith($userFoto, ['http://', 'https://']) ? $userFoto : asset($userFoto)) : null;

                            $dikumpulkanFmt = $t->dikumpulkan_at ? $t->dikumpulkan_at->locale('id')->translatedFormat('l, d M Y, H:i') . ' WIB' : null;
                            $deadlineFmt = $t->deadline ? $t->deadline->locale('id')->translatedFormat('l, d M Y, H:i') . ' WIB' : 'Tidak Ada Deadline';
                            $isLate = $t->deadline && $t->dikumpulkan_at && $t->dikumpulkan_at->gt($t->deadline);

                            $detailPayload = [
                                'id' => $t->id,
                                'nama' => $t->user->pesertaMagang->nama ?? $t->user->name ?? 'Peserta Magang',
                                'email' => $t->user->email ?? '-',
                                'program' => $t->user->pesertaMagang->program ?? ($t->user->pesertaMagang->divisi_pilihan ?? ($t->user->pesertaMagang->jurusan ?? '-')),
                                'foto_url' => $fotoUrl,
                                'judul' => $t->judul_tugas,
                                'tipe' => $t->tipe_pengajuan,
                                'status' => $t->status,
                                'nilai' => $t->nilai,
                                'deskripsi' => $t->deskripsi,
                                'link_hasil' => $t->link_hasil,
                                'berkas_hasil' => $t->berkas_hasil ? asset('storage/' . $t->berkas_hasil) : null,
                                'berkas_ext' => $t->berkas_hasil ? strtolower(pathinfo($t->berkas_hasil, PATHINFO_EXTENSION)) : '',
                                'catatan_mentor' => $t->catatan_mentor,
                                'catatan_revisi' => $t->catatan_revisi,
                                'created_at' => $t->created_at ? $t->created_at->locale('id')->translatedFormat('l, d M Y, H:i') . ' WIB' : '-',
                                'dikumpulkan_at' => $dikumpulkanFmt ?? 'Belum Dikumpulkan',
                                'deadline' => $deadlineFmt,
                                'deadline_raw' => $t->deadline ? $t->deadline->format('Y-m-d\TH:i') : '',
                                'is_late' => $isLate,
                            ];
                        @endphp
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="{{ $detailPayload['nama'] }}" style="width:34px; height:34px; border-radius:50%; object-fit:cover; border:2px solid var(--jade); flex:none;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='grid';">
                                        <div style="width:34px; height:34px; border-radius:50%; background:var(--ink); color:#fff; display:none; place-items:center; font-family:'Outfit',sans-serif; font-weight:700; font-size:13px; flex:none;">
                                            {{ strtoupper(substr($detailPayload['nama'], 0, 1)) }}
                                        </div>
                                    @else
                                        <div style="width:34px; height:34px; border-radius:50%; background:var(--ink); color:#fff; display:grid; place-items:center; font-family:'Outfit',sans-serif; font-weight:700; font-size:13px; flex:none;">
                                            {{ strtoupper(substr($detailPayload['nama'], 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $detailPayload['nama'] }}</strong>
                                        <div style="font-size:11.5px; color:var(--muted);">
                                            {{ $detailPayload['program'] }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <strong style="color:var(--ink); font-size:14px;">{{ $t->judul_tugas }}</strong>
                                    @if ($t->tipe_pengajuan === 'mandiri')
                                        <span class="iv-badge iv-badge-blue" style="font-size:10px;">Mandiri</span>
                                    @else
                                        <span class="iv-badge" style="background:#e0e7ff; color:#3730a3; font-size:10px;">Instruksi</span>
                                    @endif
                                </div>
                                <div style="font-size:12px; color:var(--muted); max-width:260px; margin-top:2px;">
                                    {{ Str::limit($t->deskripsi, 75) }}
                                </div>
                                <div style="font-size:10.5px; color:var(--muted); margin-top:4px; display:flex; flex-direction:column; gap:2px;">
                                    <div>📅 <strong>Dibuat:</strong> {{ $t->created_at ? $t->created_at->locale('id')->translatedFormat('d M Y, H:i') : '-' }} WIB</div>
                                    @if ($t->deadline)
                                        <div style="color: {{ ($isLate || (now()->gt($t->deadline) && $t->status !== 'selesai')) ? '#dc2626' : '#d97706' }}; font-weight:700;">
                                            ⏰ <strong>Deadline:</strong> {{ $t->deadline->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                            @if ($isLate)
                                                <span class="iv-badge iv-badge-danger" style="font-size:9px; padding:1px 5px; margin-left:2px;">Terlambat</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($t->status === 'selesai')
                                    <span class="iv-badge iv-badge-green" style="font-weight:700;">✔ Selesai</span>
                                @elseif($t->status === 'revisi')
                                    <span class="iv-badge iv-badge-danger" style="font-weight:700;">⚠️ Perlu Revisi</span>
                                @elseif($t->status === 'menunggu_review' || $t->status === 'dikerjakan')
                                    <span class="iv-badge iv-badge-blue" style="font-weight:700;">⏳ Perlu Periksa</span>
                                @else
                                    <span class="iv-badge iv-badge-warn">Belum Dikerjakan</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:4px;">
                                    @if ($t->dikumpulkan_at)
                                        <div style="font-size:11.5px; color:#059669; font-weight:700;">
                                            📤 {{ $t->dikumpulkan_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                        </div>
                                    @else
                                        <div style="font-size:11.5px; color:var(--muted);">
                                            ⏳ Belum Dikumpulkan
                                        </div>
                                    @endif

                                    @if($t->link_hasil)
                                        <a href="{{ $t->link_hasil }}" target="_blank" style="font-size:12px; color:#0284c7; text-decoration:underline;">
                                            🔗 Link Result Project ↗
                                        </a>
                                    @endif

                                    @if($t->berkas_hasil)
                                        <a href="{{ asset('storage/' . $t->berkas_hasil) }}" target="_blank" style="font-size:12px; color:var(--jade); text-decoration:underline;">
                                            📦 Berkas Attachment ↗
                                        </a>
                                    @endif

                                    @if(!$t->link_hasil && !$t->berkas_hasil)
                                        <span style="color:var(--muted); font-size:11.5px;">Tidak ada lampiran</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($t->status === 'selesai')
                                    <div style="font-family:'Outfit',sans-serif; font-size:16px; font-weight:800; color:var(--jade);">
                                        Nilai: {{ $t->nilai }} <span style="font-size:11px; color:var(--muted);">/ 100</span>
                                    </div>
                                    @if($t->catatan_mentor)
                                        <div style="font-size:11.5px; color:var(--muted); max-width:180px;">💬 {{ Str::limit($t->catatan_mentor, 50) }}</div>
                                    @endif
                                @elseif($t->status === 'revisi')
                                    <div style="font-size:11.5px; color:#b91c1c;">📌 <strong>Revisi:</strong> {{ Str::limit($t->catatan_revisi, 50) }}</div>
                                @else
                                    <span style="color:var(--muted); font-size:12px;">Belum dinilai</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex; gap:6px;">
                                    <button type="button" class="btn btn-sm btn-ghost" onclick='openModalDetailTugas(@json($detailPayload))' style="border:1px solid var(--line);">
                                        👁 Detail
                                    </button>
                                    <button type="button" class="btn btn-sm" style="background:linear-gradient(135deg, #166b51, #071914); color:#fff;"
                                        onclick="bukaModalNilai({{ $t->id }}, '{{ addslashes($t->judul_tugas) }}', '{{ $t->status }}', '{{ $t->nilai ?? 90 }}', '{{ addslashes($t->catatan_mentor ?? '') }}', '{{ addslashes($t->catatan_revisi ?? '') }}', '{{ $t->deadline ? $t->deadline->format('Y-m-d\TH:i') : '' }}')">
                                        ✎ {{ $t->status === 'selesai' ? 'Edit Nilai' : 'Nilai / Revisi' }}
                                    </button>
                                    <form action="{{ route('admin.tugas.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus laporan tugas ini?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $tugas->links() }}
        </div>
    @endif
</div>

<!-- Modal Berikan Tugas Instruksi Baru -->
<div id="modalTugas" class="modal-overlay">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h3 style="font-family:'Outfit',sans-serif; font-size:19px; font-weight:700; color:var(--ink); margin:0;">
                📘 Berikan Tugas / Proyek ke Peserta
            </h3>
            <button type="button" onclick="document.getElementById('modalTugas').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.tugas.store') }}">
            @csrf
            
            <div class="iv-form-group">
                <label>Pilih Peserta Magang <span style="color:var(--danger)">*</span></label>
                <select name="user_id" required class="iv-input">
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->pesertaMagang->program ?? 'Magang' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="iv-form-group">
                <label>Judul Tugas / Instruksi <span style="color:var(--danger)">*</span></label>
                <input type="text" name="judul_tugas" required placeholder="Misal: Pembuatan Modul Sertifikat PDF" class="iv-input">
            </div>

            <div class="iv-form-group">
                <label for="modalDeadlineAdd">Batas Waktu / Deadline &amp; Jam Pekerjaan (Opsional)</label>
                <input type="datetime-local" name="deadline" id="modalDeadlineAdd" class="iv-input">
                <div style="font-size:11px; color:var(--muted); margin-top:3px;">Tentukan tanggal &amp; jam batas akhir pengumpulan tugas oleh peserta magang.</div>
            </div>

            <div class="iv-form-group">
                <label>Deskripsi &amp; Detail Instruksi Pekerjaan</label>
                <textarea name="deskripsi" rows="4" placeholder="Tuliskan spesifikasi fitur, kriteria hasil, dan batas waktu pengerjaan..." class="iv-input"></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalTugas').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm">Berikan Tugas</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Nilai / Minta Revisi Admin -->
<div id="modalNilai" class="modal-overlay">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <div>
                <h3 style="font-family:'Outfit',sans-serif; font-size:18.5px; font-weight:700; color:var(--ink); margin:0;">
                    💬 Umpan Balik &amp; Feedback Mentor
                </h3>
                <p style="font-size:12px; color:var(--muted); margin:2px 0 0 0;">Mentor cukup memberikan catatan feedback atau arahan perbaikan untuk membimbing peserta.</p>
            </div>
            <button type="button" onclick="document.getElementById('modalNilai').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <div style="background:#f8fafc; border:1px solid var(--line); padding:10px 14px; border-radius:8px; margin-bottom:14px;">
            <strong style="font-size:13px; color:var(--ink);" id="modalJudulTugasNilai">Judul Tugas</strong>
        </div>

        <form id="formNilai" method="POST" action="">
            @csrf

            <!-- Feedback Mentor Field Terdepan & Utama -->
            <div class="iv-form-group">
                <label for="modal_catatan">Catatan / Umpan Balik Mentor <span style="color:var(--danger)">*</span></label>
                
                <!-- Quick Feedback Chips -->
                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:8px;">
                    <span style="font-size:11px; font-weight:700; color:var(--muted); align-self:center;">Pintasan:</span>
                    <button type="button" onclick="document.getElementById('modal_catatan').value='👍 Hasil pengerjaan tugas sangat baik, rapi, dan sesuai dengan target sprint.'" style="background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; padding:2px 8px; border-radius:12px; font-size:11px; cursor:pointer;">
                        👍 Hasil Rapi &amp; Sesuai
                    </button>
                    <button type="button" onclick="document.getElementById('modal_catatan').value='🎯 Bagus! Fitur berfungsi lancar. Silakan lanjut ke tugas/modul berikutnya.'" style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:2px 8px; border-radius:12px; font-size:11px; cursor:pointer;">
                        🎯 Lanjut ke Modul Baru
                    </button>
                    <button type="button" onclick="document.getElementById('modal_catatan').value='💡 Perlu sedikit penyempurnaan pada validasi input dan tampilan antarmuka.'" style="background:#fffbeb; border:1px solid #fde68a; color:#b45309; padding:2px 8px; border-radius:12px; font-size:11px; cursor:pointer;">
                        💡 Optimalkan Tampilan
                    </button>
                </div>

                <textarea name="catatan_mentor" id="modal_catatan" rows="3" required placeholder="Tuliskan catatan apresiasi, saran teknis, atau instruksi perbaikan..." class="iv-input"></textarea>
            </div>

            <div class="iv-form-group">
                <label for="modalStatusPenilaian">Status Keputusan</label>
                <select name="status" id="modalStatusPenilaian" class="iv-input" style="font-weight:700;" onchange="toggleRevisiField(this.value)">
                    <option value="selesai" style="color:var(--jade);">🟢 Tugas Disetujui (Selesai)</option>
                    <option value="revisi" style="color:var(--danger);">🔴 Perlu Revisi / Perbaikan</option>
                </select>
            </div>

            <div class="iv-form-group" id="groupNilai" style="display:none;">
                <label for="modal_nilai">Nilai Tugas (Opsional)</label>
                <input type="number" name="nilai" id="modal_nilai" min="0" max="100" value="95" class="iv-input" style="font-size:16px; font-weight:700; color:var(--jade);">
            </div>

            <div class="iv-form-group" id="groupRevisi" style="display:none;">
                <label for="modal_catatan_revisi" style="color:var(--danger);">Catatan Khusus Revisi Pekerjaan</label>
                <textarea name="catatan_revisi" id="modal_catatan_revisi" rows="2" placeholder="Jelaskan bagian mana yang perlu diperbaiki peserta..." class="iv-input" style="border-color:#fca5a5; background:#fffafa;"></textarea>
            </div>

            <div class="iv-form-group">
                <label for="modal_deadline">Batas Waktu / Deadline (Opsional)</label>
                <input type="datetime-local" name="deadline" id="modal_deadline" class="iv-input">
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalNilai').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm" style="font-weight:700;">💾 Kirim Feedback Mentor</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Tugas & Preview Attachment -->
<div id="modalDetailTugas" class="modal-overlay">
    <div class="modal-dialog" style="max-width:740px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px; border-bottom:1px solid #E2E8F0; padding-bottom:14px;">
            <div style="display:flex; align-items:center; gap:14px;">
                <div id="detTugasAvatarWrap"></div>
                <div>
                    <h3 id="detTugasNama" style="font-family:'Outfit',sans-serif; font-size:18px; font-weight:800; margin:0; color:#0F172A;"></h3>
                    <div id="detTugasProgram" style="font-size:12px; color:#64748B; margin-top:2px;"></div>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modalDetailTugas').style.display='none'" style="background:none; border:none; font-size:24px; cursor:pointer; color:#64748B;">&times;</button>
        </div>

        <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:16px; margin-bottom:16px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
                <h2 id="detTugasJudul" style="font-family:'Outfit',sans-serif; font-size:18px; font-weight:800; margin:0; color:#0F172A;"></h2>
                <div id="detTugasBadges" style="display:flex; gap:6px;"></div>
            </div>
            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:8px; font-size:12px; color:#64748B;">
                <div>📅 <strong>Dibuat Pada:</strong> <span id="detTugasWaktu" style="color:#0F172A;"></span></div>
                <div>⏰ <strong>Deadline / Batas Waktu:</strong> <span id="detTugasDeadline" style="color:#D97706; font-weight:700;"></span></div>
                <div style="grid-column:span 2; border-top:1px dashed #CBD5E1; padding-top:6px; margin-top:4px;">
                    📤 <strong>Dikumpulkan Real-Time:</strong> <span id="detTugasDikumpulkan" style="color:#059669; font-weight:700;"></span>
                </div>
            </div>
        </div>

        <div style="margin-bottom:16px;">
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.04em;">Deskripsi &amp; Progress Pekerjaan</div>
            <div id="detTugasDeskripsi" style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px; padding:14px; font-size:13.5px; color:#1E293B; line-height:1.6; margin-top:4px; white-space:pre-line;"></div>
        </div>

        <div style="margin-bottom:16px;">
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.04em;">Link Project &amp; Berkas Attachment</div>
            <div id="detTugasLinks" style="display:flex; flex-wrap:wrap; gap:10px; margin-top:6px;"></div>
        </div>

        <div id="detTugasPreviewWrap" style="margin-bottom:16px; display:none;">
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Pratinjau Berkas Attachment</div>
            <div id="detTugasPreviewContent" style="border:1px solid #E2E8F0; border-radius:8px; overflow:hidden; background:#0F172A; text-align:center; padding:10px;"></div>
        </div>

        <div id="detTugasNilaiWrap" style="background:#F0FDF4; border:1px solid #BBF7D0; border-radius:12px; padding:14px; margin-bottom:16px; display:none;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <strong style="font-size:14px; color:#166534;">Hasil Penilaian Mentor</strong>
                <span id="detTugasSkor" style="font-family:'Outfit',sans-serif; font-size:20px; font-weight:800; color:#15803D;"></span>
            </div>
            <div id="detTugasCatatan" style="font-size:12.5px; color:#166534; margin-top:4px;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; border-top:1px solid #E2E8F0; padding-top:14px;">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalDetailTugas').style.display='none'">Tutup Modal</button>
            <button type="button" id="btnBukaNilaiDariDetail" class="btn" style="background:linear-gradient(135deg, #166b51, #071914); color:#fff; font-weight:700;">
                ✎ Beri Penilaian / Edit Nilai
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function toggleRevisiField(status) {
        const gNilai = document.getElementById('groupNilai');
        const gRevisi = document.getElementById('groupRevisi');

        if (status === 'revisi') {
            gNilai.style.display = 'none';
            gRevisi.style.display = 'block';
        } else {
            gNilai.style.display = 'block';
            gRevisi.style.display = 'none';
        }
    }

    function bukaModalNilai(id, judul, status, nilai, catatanMentor, catatanRevisi, deadlineRaw) {
        document.getElementById('modalJudulTugasNilai').innerText = judul;
        document.getElementById('formNilai').action = '/admin/tugas/' + id + '/nilai';
        
        const selStatus = document.getElementById('modalStatusPenilaian');
        selStatus.value = (status === 'revisi') ? 'revisi' : 'selesai';
        
        document.getElementById('modal_nilai').value = nilai || 90;
        document.getElementById('modal_catatan').value = catatanMentor || '';
        document.getElementById('modal_catatan_revisi').value = catatanRevisi || '';
        document.getElementById('modal_deadline').value = deadlineRaw || '';
        
        toggleRevisiField(selStatus.value);
        document.getElementById('modalNilai').style.display = 'block';
    }

    function openModalDetailTugas(d) {
        document.getElementById('detTugasNama').innerText = d.nama;
        document.getElementById('detTugasProgram').innerText = d.program + ' (' + d.email + ')';
        document.getElementById('detTugasJudul').innerText = d.judul;
        document.getElementById('detTugasWaktu').innerText = d.created_at;
        document.getElementById('detTugasDikumpulkan').innerText = d.dikumpulkan_at;
        document.getElementById('detTugasDeadline').innerText = d.deadline + (d.is_late ? ' (Terlambat)' : '');
        document.getElementById('detTugasDeskripsi').innerText = d.deskripsi || 'Tidak ada deskripsi.';

        // Avatar
        var avatarWrap = document.getElementById('detTugasAvatarWrap');
        var initial = d.nama ? d.nama.charAt(0).toUpperCase() : 'P';
        if (d.foto_url) {
            avatarWrap.innerHTML = '<img src="' + d.foto_url + '" alt="Avatar" style="width:48px; height:48px; border-radius:50%; object-fit:cover; border:2px solid #10b981;" onerror="this.onerror=null; this.style.display=\'none\'; this.nextElementSibling.style.display=\'grid\';">' +
                '<div style="width:48px; height:48px; border-radius:50%; background:#0f172a; color:#fff; display:none; place-items:center; font-family:\'Outfit\',sans-serif; font-weight:800; font-size:18px;">' + initial + '</div>';
        } else {
            avatarWrap.innerHTML = '<div style="width:48px; height:48px; border-radius:50%; background:#0f172a; color:#fff; display:grid; place-items:center; font-family:\'Outfit\',sans-serif; font-weight:800; font-size:18px;">' + initial + '</div>';
        }

        // Badges
        var badgesHtml = '';
        if (d.tipe === 'mandiri') {
            badgesHtml += '<span class="iv-badge iv-badge-blue" style="font-size:11px;">Mandiri Peserta</span>';
        } else {
            badgesHtml += '<span class="iv-badge" style="background:#e0e7ff; color:#3730a3; font-size:11px;">Instruksi Mentor</span>';
        }

        if (d.status === 'selesai') {
            badgesHtml += '<span class="iv-badge iv-badge-green" style="font-weight:700;">✔ Selesai</span>';
        } else if (d.status === 'revisi') {
            badgesHtml += '<span class="iv-badge iv-badge-danger" style="font-weight:700;">⚠️ Perlu Revisi</span>';
        } else {
            badgesHtml += '<span class="iv-badge iv-badge-blue" style="font-weight:700;">⏳ Menunggu Review</span>';
        }
        document.getElementById('detTugasBadges').innerHTML = badgesHtml;

        // Links & Attachment Buttons
        var lWrap = document.getElementById('detTugasLinks');
        lWrap.innerHTML = '';

        if (d.link_hasil) {
            lWrap.innerHTML += '<a href="' + d.link_hasil + '" target="_blank" class="btn btn-sm" style="background:#0284c7; color:#fff;">🔗 Buka Link Project / Repository ↗</a>';
        }

        var previewWrap = document.getElementById('detTugasPreviewWrap');
        var previewContent = document.getElementById('detTugasPreviewContent');
        previewWrap.style.display = 'none';
        previewContent.innerHTML = '';

        if (d.berkas_hasil) {
            lWrap.innerHTML += '<a href="' + d.berkas_hasil + '" target="_blank" class="btn btn-sm" style="background:#10b981; color:#fff;">📦 Buka / Unduh Berkas Attachment ↗</a>';

            var ext = d.berkas_ext ? d.berkas_ext.toLowerCase() : '';
            if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)) {
                previewWrap.style.display = 'block';
                previewContent.innerHTML = '<img src="' + d.berkas_hasil + '" alt="Preview" style="max-width:100%; max-height:480px; object-fit:contain; border-radius:6px;">';
            } else if (ext === 'pdf') {
                previewWrap.style.display = 'block';
                previewContent.innerHTML = '<iframe src="' + d.berkas_hasil + '" style="width:100%; height:450px; border:none; border-radius:6px;"></iframe>';
            }
        }

        if (!d.link_hasil && !d.berkas_hasil) {
            lWrap.innerHTML = '<span class="iv-badge iv-badge-warn">Peserta belum melampirkan berkas atau link hasil.</span>';
        }

        // Score & Catatan
        var nWrap = document.getElementById('detTugasNilaiWrap');
        if (d.status === 'selesai') {
            nWrap.style.display = 'block';
            document.getElementById('detTugasSkor').innerText = 'Nilai: ' + d.nilai + ' / 100';
            document.getElementById('detTugasCatatan').innerText = d.catatan_mentor ? '💬 Catatan Mentor: "' + d.catatan_mentor + '"' : '';
        } else if (d.status === 'revisi') {
            nWrap.style.display = 'block';
            nWrap.style.background = '#FEF2F2';
            nWrap.style.borderColor = '#FCA5A5';
            document.getElementById('detTugasSkor').innerText = 'STATUS REVISI';
            document.getElementById('detTugasSkor').style.color = '#DC2626';
            document.getElementById('detTugasCatatan').innerText = '📌 Poin Perbaikan: "' + (d.catatan_revisi || '-') + '"';
            document.getElementById('detTugasCatatan').style.color = '#991B1B';
        } else {
            nWrap.style.display = 'none';
        }

        // Button Penilaian dari Detail
        document.getElementById('btnBukaNilaiDariDetail').onclick = function() {
            document.getElementById('modalDetailTugas').style.display = 'none';
            bukaModalNilai(d.id, d.judul, d.status, d.nilai, d.catatan_mentor, d.catatan_revisi, d.deadline_raw);
        };

        document.getElementById('modalDetailTugas').style.display = 'block';
    }
</script>
@endpush
