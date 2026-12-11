@extends('layouts.app')

@section('title', 'Manajemen Peserta & Permintaan Magang')
@section('subtitle', 'Kelola data talenta magang, verifikasi & ACC berkas permohonan, divisi penempatan, dan jadwal wawancara')

@push('styles')
<style>
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .metric-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        padding: 18px 20px;
        box-shadow: var(--shadow);
        position: relative;
        overflow: hidden;
    }

    .metric-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; height: 3.5px;
    }
    .metric-accent-gold::before    { background: linear-gradient(90deg, #b45309, #f59e0b); }
    .metric-accent-emerald::before { background: linear-gradient(90deg, #166b51, #10b981); }
    .metric-accent-danger::before  { background: linear-gradient(90deg, #dc2626, #ef4444); }

    .metric-val {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 700;
        line-height: 1;
        margin-top: 6px;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(7, 25, 20, 0.65);
        backdrop-filter: blur(8px);
        z-index: 9999;
        overflow-y: auto;
        padding: 40px 20px;
    }

    .modal-dialog {
        background: #ffffff;
        border-radius: var(--radius-xl);
        max-width: 600px;
        width: 100%;
        margin: 30px auto;
        padding: 28px;
        box-shadow: 0 24px 48px -12px rgba(7, 25, 20, 0.25);
        border: 1px solid var(--line);
    }

    @media (max-width: 900px) {
        .metric-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<!-- Metric Cards Status Pengajuan Magang -->
<div class="metric-grid">
    <a href="{{ route('admin.peserta.index', ['status_pengajuan' => 'Diproses']) }}" class="metric-card metric-accent-gold" style="text-decoration:none; color:inherit;">
        <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Permintaan Magang Perlu ACC</div>
        <div class="metric-val" style="color:var(--gold);">{{ $totalPermintaanDiproses }} <span style="font-size:13px; font-weight:500;">berkas</span></div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Menunggu verifikasi &amp; persetujuan HRD</div>
    </a>

    <a href="{{ route('admin.peserta.index', ['status_pengajuan' => 'Diterima']) }}" class="metric-card metric-accent-emerald" style="text-decoration:none; color:inherit;">
        <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Pengajuan Diterima (ACC)</div>
        <div class="metric-val" style="color:var(--jade);">{{ $totalDiterima }} <span style="font-size:13px; font-weight:500;">peserta</span></div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Resmi diterima &amp; penempatan divisi</div>
    </a>

    <a href="{{ route('admin.peserta.index', ['status_pengajuan' => 'Ditolak']) }}" class="metric-card metric-accent-danger" style="text-decoration:none; color:inherit;">
        <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Pengajuan Ditolak</div>
        <div class="metric-val" style="color:var(--danger);">{{ $totalDitolak }} <span style="font-size:13px; font-weight:500;">berkas</span></div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Berkas tidak memenuhi syarat</div>
    </a>
</div>

<!-- Header Action & Filter Bar -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:14px;">
    <!-- Form Pencarian & Filter -->
    <form method="GET" action="{{ route('admin.peserta.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, institusi..." class="iv-input" style="width:240px;">

        <select name="program" class="iv-input" style="width:auto;" onchange="this.form.submit()">
            <option value="">Semua Divisi</option>
            @foreach ($programs as $prog)
                <option value="{{ $prog }}" {{ request('program') === $prog ? 'selected' : '' }}>{{ $prog }}</option>
            @endforeach
        </select>

        <select name="status_pengajuan" class="iv-input" style="width:auto;" onchange="this.form.submit()">
            <option value="">Semua Status Pengajuan</option>
            <option value="Diproses" {{ request('status_pengajuan') === 'Diproses' ? 'selected' : '' }}>🟡 Diproses (Perlu ACC)</option>
            <option value="Diterima" {{ request('status_pengajuan') === 'Diterima' ? 'selected' : '' }}>🟢 Diterima (ACC)</option>
            <option value="Ditolak" {{ request('status_pengajuan') === 'Ditolak' ? 'selected' : '' }}>🔴 Ditolak</option>
            <option value="Belum Lengkap" {{ request('status_pengajuan') === 'Belum Lengkap' ? 'selected' : '' }}>⚪ Belum Lengkap</option>
        </select>

        <button type="submit" class="btn btn-sm">Filter</button>
        @if (request()->hasAny(['q', 'program', 'status', 'status_pengajuan']))
            <a href="{{ route('admin.peserta.index') }}" class="btn btn-sm btn-ghost">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.peserta.create') }}" class="btn btn-sm">
        + Daftarkan Peserta Baru
    </a>
</div>

<div class="card">
    <div class="card-head">
        <div>
            <h2>Daftar Peserta &amp; Permintaan Magang Masuk</h2>
            <p style="font-size:12px; color:var(--muted); margin-top:2px;">Direktori data permohonan magang dan penempatan divisi Inovindo Academy</p>
        </div>
        <span class="tag gold">{{ $pesertas->total() }} Peserta</span>
    </div>

    @if ($pesertas->isEmpty())
        <div class="empty">
            <strong>Tidak Ada Data Permintaan Magang Ditemukan</strong>
            Coba sesuaikan filter pencarian atau tanggal yang dipilih.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Peserta Magang</th>
                        <th>Institusi / Kampus</th>
                        <th>Divisi Pilihan</th>
                        <th>Status Pengajuan (HRD)</th>
                        <th>Berkas Permohonan</th>
                        <th>Status Magang</th>
                        <th style="text-align:right;">Aksi Verifikasi / ACC</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesertas as $p)
                        @php
                            $spStatus = $p->status_pengajuan ?? 'Belum Lengkap';
                            $spBadge = match($spStatus) {
                                'Diterima' => 'iv-badge-green',
                                'Diproses' => 'iv-badge-warn',
                                'Ditolak' => 'iv-badge-danger',
                                default => 'iv-badge-blue'
                            };
                            $userFoto = $p->foto;
                            $fotoUrl = !empty($userFoto) ? (\Illuminate\Support\Str::startsWith($userFoto, ['http://', 'https://']) ? $userFoto : asset($userFoto)) : null;
                        @endphp
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="{{ $p->nama }}" style="width:34px; height:34px; border-radius:50%; object-fit:cover; border:2px solid var(--jade); flex:none;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='grid';">
                                        <div style="width:34px; height:34px; border-radius:50%; background:var(--ink); color:#fff; display:none; place-items:center; font-family:'Outfit',sans-serif; font-weight:700; font-size:13px; flex:none;">
                                            {{ strtoupper(substr($p->nama, 0, 1)) }}
                                        </div>
                                    @else
                                        <div style="width:34px; height:34px; border-radius:50%; background:var(--ink); color:#fff; display:grid; place-items:center; font-family:'Outfit',sans-serif; font-weight:700; font-size:13px; flex:none;">
                                            {{ strtoupper(substr($p->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $p->nama }}</strong>
                                        <div style="font-size:11.5px; color:var(--muted);">{{ $p->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $p->institusi ?? '-' }}</div>
                                <div style="font-size:11.5px; color:var(--muted);">{{ $p->no_hp ?? '-' }}</div>
                            </td>
                            <td>
                                <strong style="color:var(--jade);">{{ $p->divisi_pilihan ?? ($p->program ?? 'Web Dev') }}</strong>
                            </td>
                            <td>
                                <span class="iv-badge {{ $spBadge }}" style="font-weight:700;">
                                    {{ $spStatus === 'Diterima' ? '✔ Diterima (ACC)' : ($spStatus === 'Diproses' ? '🟡 Diproses (Review)' : $spStatus) }}
                                </span>
                                @if ($p->wawancara_at)
                                    <div style="font-size:10.5px; color:#0284c7; margin-top:2px;">
                                        🗓 Wawancara: {{ \Carbon\Carbon::parse($p->wawancara_at)->format('d M, H:i') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @php
                                    $resolveBerkasUrl = function (?string $path) {
                                        if (empty($path)) return null;
                                        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) return $path;
                                        if (\Illuminate\Support\Str::startsWith($path, ['uploads/', 'storage/'])) return asset($path);
                                        return asset('storage/' . $path);
                                    };
                                    $suratUrl = $resolveBerkasUrl($p->surat_pengantar);
                                    $transkripUrl = $resolveBerkasUrl($p->transkrip_nilai);
                                    $pendukungUrl = $resolveBerkasUrl($p->berkas_pendukung);
                                @endphp
                                <div style="display:flex; flex-direction:column; gap:3px;">
                                    @if ($suratUrl)
                                        <a href="{{ $suratUrl }}" target="_blank" style="font-size:11.5px; color:#0284c7; text-decoration:underline;">
                                            📄 Surat Pengantar ↗
                                        </a>
                                    @endif

                                    @if ($transkripUrl)
                                        <a href="{{ $transkripUrl }}" target="_blank" style="font-size:11px; color:#0284c7; text-decoration:underline;">
                                            📊 Transkrip Nilai ↗
                                        </a>
                                    @endif

                                    @if ($pendukungUrl)
                                        <a href="{{ $pendukungUrl }}" target="_blank" style="font-size:11px; color:#0284c7; text-decoration:underline;">
                                            📦 Berkas Pendukung ↗
                                        </a>
                                    @endif

                                    @if ($p->link_cv)
                                        @php
                                            $cvUrl = \Illuminate\Support\Str::startsWith($p->link_cv, ['http://', 'https://']) 
                                                ? $p->link_cv 
                                                : 'https://' . ltrim($p->link_cv, '/');
                                        @endphp
                                        <a href="{{ $cvUrl }}" target="_blank" style="font-size:11px; color:#166b51; text-decoration:underline;">
                                            🔗 Link CV / Portofolio ↗
                                        </a>
                                    @endif

                                    @if (!$suratUrl && !$transkripUrl && !$pendukungUrl && empty($p->link_cv))
                                        <span style="font-size:11px; color:var(--muted);">Belum ada berkas</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="iv-badge {{ $p->status === 'aktif' ? 'iv-badge-green' : 'iv-badge-warn' }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex; gap:6px;">
                                    <button type="button" class="btn btn-sm btn-acc-modal" style="background:linear-gradient(135deg, #166b51, #071914); color:#fff; border:none; cursor:pointer;"
                                        data-id="{{ $p->id }}"
                                        data-nama="{{ $p->nama }}"
                                        data-divisi="{{ $p->divisi_pilihan ?? $p->program ?? 'Web Development' }}"
                                        data-status="{{ $p->status_pengajuan ?? 'Diproses' }}"
                                        data-wawancara="{{ $p->wawancara_at ? \Carbon\Carbon::parse($p->wawancara_at)->format('Y-m-d\TH:i') : '' }}"
                                        data-catatan="{{ $p->catatan_hrd ?? '' }}"
                                        data-action="{{ route('admin.peserta.acc', $p) }}"
                                        onclick="openModalAcc(this)">
                                        ⚡ Verifikasi &amp; ACC
                                    </button>
                                    <form action="{{ route('admin.peserta.destroy', $p) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data peserta magang ini secara PERMANEN beserta seluruh berkas dan akun loginnya?');" style="display:inline;">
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
            {{ $pesertas->links() }}
        </div>
    @endif
</div>

<!-- Modal Verifikasi & ACC Permintaan Magang -->
<div id="modalAcc" class="modal-overlay">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h3 style="font-family:'Outfit',sans-serif; font-size:19px; font-weight:700; color:var(--ink); margin:0;">
                ⚡ Verifikasi &amp; ACC Permintaan Magang
            </h3>
            <button type="button" onclick="document.getElementById('modalAcc').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
            <strong style="font-size:14px; color:var(--ink);" id="modalNamaPeserta">Nama Peserta</strong>
            <div style="font-size:12px; color:var(--muted); margin-top:2px;">Persetujuan penempatan divisi &amp; keputusan verifikasi HRD Inovindo</div>
        </div>

        <form id="formAcc" method="POST" action="">
            @csrf
            
            <div class="iv-form-group">
                <label for="modalStatusPengajuan">Keputusan Status Pengajuan <span style="color:var(--danger)">*</span></label>
                <select name="status_pengajuan" id="modalStatusPengajuan" required class="iv-input" style="font-weight:700;">
                    <option value="Diterima" style="color:var(--jade);">🟢 Diterima (ACC &amp; Penempatan Divisi)</option>
                    <option value="Diproses" style="color:var(--gold);">🟡 Diproses (Dalam Peninjauan Berkas)</option>
                    <option value="Ditolak" style="color:var(--danger);">🔴 Ditolak (Tidak Memenuhi Syarat)</option>
                    <option value="Belum Lengkap">⚪ Belum Lengkap (Perlu Tambahan Berkas)</option>
                </select>
                <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">
                    *Memilih <strong>Diterima (ACC)</strong> akan otomatis mengaktifkan akun peserta dan memperbarui progres ke Tahap 4.
                </div>
            </div>

            <div class="iv-form-group">
                <label for="modalDivisiPilihan">Divisi Penempatan Magang <span style="color:var(--danger)">*</span></label>
                <select name="divisi_pilihan" id="modalDivisiPilihan" required class="iv-input">
                    <option value="Web Development">Web Development (PHP / Laravel / JS)</option>
                    <option value="Mobile Development">Mobile Application (Flutter / Android)</option>
                    <option value="UI/UX Design">UI/UX &amp; Product Design</option>
                    <option value="Digital Marketing">Digital Marketing &amp; Content Creator</option>
                    <option value="Graphic Design">Graphic Design &amp; Multimedia</option>
                    <option value="IT Support & Network">IT Support &amp; Network Engineer</option>
                </select>
            </div>

            <div class="iv-form-group">
                <label for="modalWawancaraAt">Jadwal Sesi Wawancara (Opsional)</label>
                <input type="datetime-local" name="wawancara_at" id="modalWawancaraAt" class="iv-input">
                <div style="font-size:11px; color:var(--muted); margin-top:3px;">Isi jika ingin mengundang peserta ke sesi wawancara sebelum penempatan.</div>
            </div>

            <div class="iv-form-group">
                <label for="modalCatatanHrd">Catatan &amp; Instruksi dari HRD / Mentor</label>
                <textarea name="catatan_hrd" id="modalCatatanHrd" rows="3" placeholder="Misal: Selamat! Berkas permohonan magang disetujui. Silakan hadir briefing pertama pada tanggal 1 Oktober..." class="iv-input"></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalAcc').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm" style="background:linear-gradient(135deg, #166b51, #071914);">
                    💾 Simpan &amp; ACC Permintaan Magang
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openModalAcc(target) {
        var btn = (target instanceof HTMLElement) ? target : this;
        if (!btn || !btn.getAttribute) return;

        var id = btn.getAttribute('data-id');
        var nama = btn.getAttribute('data-nama');
        var divisi = btn.getAttribute('data-divisi');
        var statusPengajuan = btn.getAttribute('data-status');
        var wawancaraAt = btn.getAttribute('data-wawancara');
        var catatanHrd = btn.getAttribute('data-catatan');
        var actionUrl = btn.getAttribute('data-action');

        document.getElementById('modalNamaPeserta').innerText = nama || 'Peserta Magang';
        document.getElementById('modalDivisiPilihan').value = divisi || 'Web Development';
        document.getElementById('modalStatusPengajuan').value = statusPengajuan || 'Diterima';
        document.getElementById('modalWawancaraAt').value = wawancaraAt || '';
        document.getElementById('modalCatatanHrd').value = catatanHrd || '';
        document.getElementById('formAcc').action = actionUrl || ('/admin/peserta/' + id + '/acc');

        var modal = document.getElementById('modalAcc');
        if (modal) {
            modal.style.display = 'block';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('modalAcc');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal && modal.style.display === 'block') {
                modal.style.display = 'none';
            }
        });
    });
</script>
@endpush
