@extends('layouts.app')

@section('title', 'Data Peserta Magang')
@section('subtitle', 'Direktori & detail lengkap data biodata, institusi, berkas, dan penempatan peserta magang')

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
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .metric-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; height: 3.5px;
    }
    .metric-accent-emerald::before { background: linear-gradient(90deg, #10b981, #059669); }
    .metric-accent-blue::before    { background: linear-gradient(90deg, #0284c7, #38bdf8); }
    .metric-accent-purple::before  { background: linear-gradient(90deg, #8b5cf6, #c084fc); }
    .metric-accent-gold::before    { background: linear-gradient(90deg, #f59e0b, #fbbf24); }

    .metric-val {
        font-family: 'Outfit', sans-serif;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.1;
        margin-top: 6px;
        color: var(--text-main);
    }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(8px);
        z-index: 1000;
        overflow-y: auto;
        padding: 30px 16px;
    }

    .modal-dialog-lg {
        background: #ffffff;
        border-radius: var(--radius-xl);
        max-width: 840px;
        width: 100%;
        margin: 20px auto;
        padding: 28px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        border: 1px solid var(--line);
    }

    .detail-section {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 16px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px 20px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .detail-value {
        font-size: 13.5px;
        font-weight: 600;
        color: #0F172A;
        margin-top: 2px;
    }

    @media (max-width: 900px) {
        .metric-grid { grid-template-columns: repeat(2, 1fr); }
        .detail-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<!-- Metric Cards Summary -->
<div class="metric-grid">
    <div class="metric-card metric-accent-emerald">
        <div style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Total Peserta</div>
        <div class="metric-val" style="color:#059669;">{{ $totalPeserta }} <span style="font-size:13px; font-weight:500; color:var(--text-muted);">orang</span></div>
        <div style="font-size:11.5px; color:var(--text-muted); margin-top:4px;">Terdaftar di sistem</div>
    </div>

    <div class="metric-card metric-accent-blue">
        <div style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Peserta Aktif</div>
        <div class="metric-val" style="color:#0284c7;">{{ $totalAktif }} <span style="font-size:13px; font-weight:500; color:var(--text-muted);">peserta</span></div>
        <div style="font-size:11.5px; color:var(--text-muted); margin-top:4px;">Sedang melaksanakan magang</div>
    </div>

    <div class="metric-card metric-accent-purple">
        <div style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Perguruan Tinggi</div>
        <div class="metric-val" style="color:#7c3aed;">{{ $totalKampus }} <span style="font-size:13px; font-weight:500; color:var(--text-muted);">institusi</span></div>
        <div style="font-size:11.5px; color:var(--text-muted); margin-top:4px;">Asal sekolah / kampus mitra</div>
    </div>

    <div class="metric-card metric-accent-gold">
        <div style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Penempatan Ruangan</div>
        <div class="metric-val" style="color:#d97706;">{{ $totalDitempatkan }} <span style="font-size:13px; font-weight:500; color:var(--text-muted);">tersebar</span></div>
        <div style="font-size:11.5px; color:var(--text-muted); margin-top:4px;">Mendapatkan titik lokasi/ruang</div>
    </div>
</div>

<!-- Header & Filter Bar -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:14px;">
    <form method="GET" action="{{ route('admin.peserta.data') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; width:100%;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, NIM, institusi, HP..." class="iv-input" style="width:260px;">

        <select name="program" class="iv-input" style="width:auto;" onchange="this.form.submit()">
            <option value="">Semua Divisi</option>
            @foreach ($programs as $prog)
                <option value="{{ $prog }}" {{ request('program') === $prog ? 'selected' : '' }}>{{ $prog }}</option>
            @endforeach
        </select>

        <select name="status" class="iv-input" style="width:auto;" onchange="this.form.submit()">
            <option value="">Semua Status Magang</option>
            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>🟢 Aktif</option>
            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>🔵 Selesai</option>
            <option value="non-aktif" {{ request('status') === 'non-aktif' ? 'selected' : '' }}>🔴 Non-Aktif</option>
        </select>

        <select name="ruangan_id" class="iv-input" style="width:auto;" onchange="this.form.submit()">
            <option value="">Semua Ruangan</option>
            @foreach ($ruangans as $r)
                <option value="{{ $r->id }}" {{ request('ruangan_id') == $r->id ? 'selected' : '' }}>{{ $r->nama_ruangan }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-sm">Filter</button>
        @if (request()->hasAny(['q', 'program', 'status', 'ruangan_id']))
            <a href="{{ route('admin.peserta.data') }}" class="btn btn-sm btn-ghost">Reset</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="card-head">
        <div>
            <h2>Direktori Data Peserta Magang</h2>
            <p style="font-size:12px; color:var(--text-muted); margin-top:2px;">Inspeksi data biodata lengkap, institusi, kontak, berkas, dan penempatan ruangan</p>
        </div>
        <span class="tag gold">{{ $pesertas->total() }} Peserta Magang</span>
    </div>

    @if ($pesertas->isEmpty())
        <div class="empty">
            <strong>Tidak Ada Data Peserta Magang Ditemukan</strong>
            Coba sesuaikan kata kunci atau filter yang Anda pilih.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Peserta Magang</th>
                        <th>Institusi / Sekolah</th>
                        <th>Divisi &amp; Ruangan</th>
                        <th>Kontak &amp; Email</th>
                        <th>Periode Magang</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi Info</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesertas as $p)
                        @php
                            $userFoto = $p->foto;
                            $fotoUrl = !empty($userFoto) ? (\Illuminate\Support\Str::startsWith($userFoto, ['http://', 'https://']) ? $userFoto : asset($userFoto)) : null;

                            $detailPayload = [
                                'nama' => $p->nama,
                                'email' => $p->email,
                                'no_hp' => $p->no_hp ?? ($p->no_telp ?? '-'),
                                'jenis_kelamin' => $p->jenis_kelamin ?? '-',
                                'tempat_lahir' => $p->tempat_lahir ?? '-',
                                'tanggal_lahir' => $p->tanggal_lahir ? $p->tanggal_lahir->format('d F Y') : '-',
                                'agama' => $p->agama ?? '-',
                                'tentang_saya' => $p->tentang_saya ?? '-',
                                'institusi' => $p->institusi ?? ($p->universitas ?? '-'),
                                'program' => $p->program ?? ($p->jurusan ?? '-'),
                                'nim' => $p->nim ?? ($p->nisn_nim_nip ?? '-'),
                                'tahun_masuk' => $p->tahun_masuk ?? '-',
                                'divisi_pilihan' => $p->divisi_pilihan ?? ($p->program ?? 'Web Development'),
                                'ruangan' => $p->ruangan ? $p->ruangan->nama_ruangan : 'Belum Ditentukan',
                                'lokasi_ruangan' => $p->ruangan ? $p->ruangan->lokasi : '-',
                                'periode_mulai' => $p->periode_mulai ? $p->periode_mulai->format('d M Y') : ($p->tanggal_mulai ? $p->tanggal_mulai->format('d M Y') : '-'),
                                'periode_selesai' => $p->periode_selesai ? $p->periode_selesai->format('d M Y') : ($p->tanggal_selesai ? $p->tanggal_selesai->format('d M Y') : '-'),
                                'alamat' => $p->alamat ?? ($p->alamat_rumah ?? '-'),
                                'alamat_kos' => $p->alamat_kos ?? '-',
                                'kota' => $p->kota ?? ($p->kota_kabupaten ?? '-'),
                                'provinsi' => $p->provinsi ?? '-',
                                'kode_pos' => $p->kode_pos ?? '-',
                                'surat_pengantar' => $p->surat_pengantar ? (\Illuminate\Support\Str::startsWith($p->surat_pengantar, ['http://', 'https://']) ? $p->surat_pengantar : (\Illuminate\Support\Str::startsWith($p->surat_pengantar, ['uploads/', 'storage/']) ? asset($p->surat_pengantar) : asset('storage/' . $p->surat_pengantar))) : null,
                                'transkrip_nilai' => $p->transkrip_nilai ? (\Illuminate\Support\Str::startsWith($p->transkrip_nilai, ['http://', 'https://']) ? $p->transkrip_nilai : (\Illuminate\Support\Str::startsWith($p->transkrip_nilai, ['uploads/', 'storage/']) ? asset($p->transkrip_nilai) : asset('storage/' . $p->transkrip_nilai))) : null,
                                'berkas_pendukung' => $p->berkas_pendukung ? (\Illuminate\Support\Str::startsWith($p->berkas_pendukung, ['http://', 'https://']) ? $p->berkas_pendukung : (\Illuminate\Support\Str::startsWith($p->berkas_pendukung, ['uploads/', 'storage/']) ? asset($p->berkas_pendukung) : asset('storage/' . $p->berkas_pendukung))) : null,
                                'link_cv' => $p->link_cv ? (\Illuminate\Support\Str::startsWith($p->link_cv, ['http://', 'https://']) ? $p->link_cv : 'https://' . ltrim($p->link_cv, '/')) : ($p->portfolio ?? null),
                                'linkedin' => $p->linkedin ?? null,
                                'instagram' => $p->instagram ?? null,
                                'facebook' => $p->facebook ?? null,
                                'status' => $p->status ?? 'aktif',
                                'status_pengajuan' => $p->status_pengajuan ?? 'Diproses',
                                'foto_url' => $fotoUrl,
                                'total_absensi' => $p->absensis_count ?? 0,
                            ];
                        @endphp
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="{{ $p->nama }}" style="width:38px; height:38px; border-radius:50%; object-fit:cover; border:2px solid #10b981; flex:none;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='grid';">
                                        <div style="width:38px; height:38px; border-radius:50%; background:#0f172a; color:#fff; display:none; place-items:center; font-family:'Outfit',sans-serif; font-weight:700; font-size:14px; flex:none;">
                                            {{ strtoupper(substr($p->nama, 0, 1)) }}
                                        </div>
                                    @else
                                        <div style="width:38px; height:38px; border-radius:50%; background:#0f172a; color:#fff; display:grid; place-items:center; font-family:'Outfit',sans-serif; font-weight:700; font-size:14px; flex:none;">
                                            {{ strtoupper(substr($p->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <strong style="color:var(--text-main); font-size:14px;">{{ $p->nama }}</strong>
                                        <div style="font-size:11.5px; color:var(--text-muted);">NIM/NISN: {{ $p->nim ?? ($p->nisn_nim_nip ?? '-') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><strong>{{ $p->institusi ?? ($p->universitas ?? '-') }}</strong></div>
                                <div style="font-size:11.5px; color:var(--text-muted);">{{ $p->program ?? ($p->jurusan ?? '-') }}</div>
                            </td>
                            <td>
                                <div style="font-weight:700; color:#059669;">{{ $p->divisi_pilihan ?? ($p->program ?? 'Web Dev') }}</div>
                                <div style="font-size:11.5px; color:#64748b;">
                                    🏢 {{ $p->ruangan ? $p->ruangan->nama_ruangan : 'Belum Ditentukan' }}
                                </div>
                            </td>
                            <td>
                                <div style="font-size:12.5px;">{{ $p->email }}</div>
                                <div style="font-size:11.5px; color:var(--text-muted);">📞 {{ $p->no_hp ?? ($p->no_telp ?? '-') }}</div>
                            </td>
                            <td>
                                <div style="font-size:12px; font-weight:600;">
                                    {{ $p->periode_mulai ? $p->periode_mulai->format('d M Y') : '-' }}
                                </div>
                                <div style="font-size:11px; color:var(--text-muted);">
                                    s.d {{ $p->periode_selesai ? $p->periode_selesai->format('d M Y') : '-' }}
                                </div>
                            </td>
                            <td>
                                <span class="iv-badge {{ $p->status === 'aktif' ? 'iv-badge-green' : ($p->status === 'selesai' ? 'iv-badge-blue' : 'iv-badge-danger') }}" style="font-weight:700;">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex; gap:6px; align-items:center;">
                                    <button type="button" class="btn btn-sm btn-ghost" onclick='openModalDetail(@json($detailPayload))' style="border:1px solid var(--line);">
                                        👁 Detail Data
                                    </button>
                                    <form action="{{ route('admin.peserta.destroy', $p) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data peserta magang ini secara PERMANEN beserta seluruh berkas dan akun loginnya?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" style="background:#ef4444; color:#fff; border:none; border-radius:6px; padding:6px 12px; font-weight:600; font-size:12px; cursor:pointer;">
                                            🗑 Hapus
                                        </button>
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

<!-- Modal Detail Data Peserta Magang -->
<div id="modalDetail" class="modal-overlay">
    <div class="modal-dialog-lg">
        <!-- Modal Header -->
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px; border-bottom:1px solid #E2E8F0; padding-bottom:16px;">
            <div style="display:flex; align-items:center; gap:16px;">
                <div id="detAvatarWrap"></div>
                <div>
                    <h2 id="detNama" style="font-family:'Outfit',sans-serif; font-size:22px; font-weight:800; margin:0; color:#0F172A;"></h2>
                    <div style="display:flex; align-items:center; gap:8px; margin-top:4px; flex-wrap:wrap;">
                        <span id="detDivisiBadge" class="iv-badge iv-badge-green" style="font-weight:700;"></span>
                        <span id="detStatusBadge" class="iv-badge iv-badge-blue" style="font-weight:700;"></span>
                        <span style="font-size:12px; color:#64748B;">| Total Kehadiran: <strong id="detAbsensi" style="color:#0F172A;">0</strong> Hari</span>
                    </div>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modalDetail').style.display='none'" style="background:none; border:none; font-size:24px; cursor:pointer; color:#64748B;">&times;</button>
        </div>

        <!-- Section 1: Biodata Pribadi -->
        <div class="detail-section">
            <h3 style="font-size:14px; font-weight:700; color:#10B981; margin-bottom:12px; display:flex; align-items:center; gap:6px;">
                👤 Biodata Pribadi &amp; Kontak
            </h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Alamat Email</span>
                    <span class="detail-value" id="detEmail">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">No. Telepon / WhatsApp</span>
                    <span class="detail-value" id="detNoHp">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Jenis Kelamin</span>
                    <span class="detail-value" id="detJenisKelamin">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tempat &amp; Tanggal Lahir</span>
                    <span class="detail-value" id="detTTL">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Agama</span>
                    <span class="detail-value" id="detAgama">-</span>
                </div>
                <div class="detail-item" style="grid-column: span 2;">
                    <span class="detail-label">Tentang Saya / Bio</span>
                    <span class="detail-value" id="detTentangSaya" style="font-weight:400; color:#334155;">-</span>
                </div>
            </div>
        </div>

        <!-- Section 2: Informasi Akademik & Penempatan -->
        <div class="detail-section">
            <h3 style="font-size:14px; font-weight:700; color:#0284C7; margin-bottom:12px; display:flex; align-items:center; gap:6px;">
                🎓 Informasi Akademik &amp; Penempatan
            </h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Institusi / Sekolah / Kampus</span>
                    <span class="detail-value" id="detInstitusi">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Jurusan / Program Studi</span>
                    <span class="detail-value" id="detProgram">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">NIM / NISN / NIP</span>
                    <span class="detail-value" id="detNim">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tahun Masuk</span>
                    <span class="detail-value" id="detTahunMasuk">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Ruangan Lokasi Magang</span>
                    <span class="detail-value" id="detRuangan" style="color:#059669;">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Periode Tanggal Magang</span>
                    <span class="detail-value" id="detPeriode">-</span>
                </div>
            </div>
        </div>

        <!-- Section 3: Alamat Domisili -->
        <div class="detail-section">
            <h3 style="font-size:14px; font-weight:700; color:#8B5CF6; margin-bottom:12px; display:flex; align-items:center; gap:6px;">
                🏠 Alamat Domisili &amp; Tempat Tinggal
            </h3>
            <div class="detail-grid">
                <div class="detail-item" style="grid-column: span 2;">
                    <span class="detail-label">Alamat Rumah Lengkap</span>
                    <span class="detail-value" id="detAlamat">-</span>
                </div>
                <div class="detail-item" style="grid-column: span 2;">
                    <span class="detail-label">Alamat Kos / Tempat Tinggal Sementara</span>
                    <span class="detail-value" id="detAlamatKos">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Kota / Kabupaten &amp; Provinsi</span>
                    <span class="detail-value" id="detKotaProv">-</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Kode Pos</span>
                    <span class="detail-value" id="detKodePos">-</span>
                </div>
            </div>
        </div>

        <!-- Section 4: Berkas Dokumen & Tautan -->
        <div class="detail-section" style="margin-bottom:0;">
            <h3 style="font-size:14px; font-weight:700; color:#D97706; margin-bottom:12px; display:flex; align-items:center; gap:6px;">
                📂 Berkas Permohonan &amp; Media Sosial
            </h3>
            <div style="display:flex; flex-wrap:wrap; gap:10px;" id="detBerkasLinks">
                <!-- Links filled dynamically by JS -->
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; margin-top:20px;">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalDetail').style.display='none'">Tutup Modal</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openModalDetail(d) {
        document.getElementById('detNama').innerText = d.nama;
        document.getElementById('detDivisiBadge').innerText = 'Divisi: ' + d.divisi_pilihan;
        document.getElementById('detStatusBadge').innerText = 'Status: ' + d.status.toUpperCase();
        document.getElementById('detAbsensi').innerText = d.total_absensi;

        // Avatar
        var avatarWrap = document.getElementById('detAvatarWrap');
        var initial = d.nama ? d.nama.charAt(0).toUpperCase() : 'P';
        if (d.foto_url) {
            avatarWrap.innerHTML = '<img src="' + d.foto_url + '" alt="Avatar" style="width:54px; height:54px; border-radius:50%; object-fit:cover; border:2.5px solid #10b981;" onerror="this.onerror=null; this.style.display=\'none\'; this.nextElementSibling.style.display=\'grid\';">' +
                '<div style="width:54px; height:54px; border-radius:50%; background:#0f172a; color:#fff; display:none; place-items:center; font-family:\'Outfit\',sans-serif; font-weight:800; font-size:20px;">' + initial + '</div>';
        } else {
            avatarWrap.innerHTML = '<div style="width:54px; height:54px; border-radius:50%; background:#0f172a; color:#fff; display:grid; place-items:center; font-family:\'Outfit\',sans-serif; font-weight:800; font-size:20px;">' + initial + '</div>';
        }

        // Section 1
        document.getElementById('detEmail').innerText = d.email;
        document.getElementById('detNoHp').innerText = d.no_hp;
        document.getElementById('detJenisKelamin').innerText = d.jenis_kelamin;
        document.getElementById('detTTL').innerText = (d.tempat_lahir !== '-' ? d.tempat_lahir + ', ' : '') + d.tanggal_lahir;
        document.getElementById('detAgama').innerText = d.agama;
        document.getElementById('detTentangSaya').innerText = d.tentang_saya;

        // Section 2
        document.getElementById('detInstitusi').innerText = d.institusi;
        document.getElementById('detProgram').innerText = d.program;
        document.getElementById('detNim').innerText = d.nim;
        document.getElementById('detTahunMasuk').innerText = d.tahun_masuk;
        document.getElementById('detRuangan').innerText = d.ruangan + (d.lokasi_ruangan !== '-' ? ' (' + d.lokasi_ruangan + ')' : '');
        document.getElementById('detPeriode').innerText = d.periode_mulai + ' s.d ' + d.periode_selesai;

        // Section 3
        document.getElementById('detAlamat').innerText = d.alamat;
        document.getElementById('detAlamatKos').innerText = d.alamat_kos;
        document.getElementById('detKotaProv').innerText = (d.kota !== '-' ? d.kota : '') + (d.provinsi !== '-' ? ', ' + d.provinsi : '-');
        document.getElementById('detKodePos').innerText = d.kode_pos;

        // Section 4 Links
        var bWrap = document.getElementById('detBerkasLinks');
        bWrap.innerHTML = '';

        if (d.surat_pengantar) {
            bWrap.innerHTML += '<a href="' + d.surat_pengantar + '" target="_blank" class="btn btn-sm" style="background:#0284c7; color:#fff;">📄 Surat Pengantar Kampus ↗</a>';
        } else {
            bWrap.innerHTML += '<span class="iv-badge iv-badge-warn">Surat Pengantar: Belum Diunggah</span>';
        }

        if (d.transkrip_nilai) {
            bWrap.innerHTML += '<a href="' + d.transkrip_nilai + '" target="_blank" class="btn btn-sm" style="background:#0284c7; color:#fff;">📊 Transkrip Nilai ↗</a>';
        }

        if (d.berkas_pendukung) {
            bWrap.innerHTML += '<a href="' + d.berkas_pendukung + '" target="_blank" class="btn btn-sm" style="background:#475569; color:#fff;">📦 Berkas Pendukung ↗</a>';
        }

        if (d.link_cv) {
            bWrap.innerHTML += '<a href="' + d.link_cv + '" target="_blank" class="btn btn-sm" style="background:#10b981; color:#fff;">🔗 Link CV / Portfolio ↗</a>';
        }

        if (d.linkedin) {
            bWrap.innerHTML += '<a href="' + d.linkedin + '" target="_blank" class="btn btn-sm btn-ghost">🌐 LinkedIn</a>';
        }
        if (d.instagram) {
            bWrap.innerHTML += '<a href="' + d.instagram + '" target="_blank" class="btn btn-sm btn-ghost">📷 Instagram</a>';
        }
        if (d.facebook) {
            bWrap.innerHTML += '<a href="' + d.facebook + '" target="_blank" class="btn btn-sm btn-ghost">📘 Facebook</a>';
        }

        document.getElementById('modalDetail').style.display = 'block';
    }
</script>
@endpush
