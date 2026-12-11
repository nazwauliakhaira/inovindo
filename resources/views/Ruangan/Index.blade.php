@extends('layouts.app')

@section('title', 'Manajemen Ruangan & Titik Geofencing')
@section('subtitle', 'Kelola data master ruangan kantor, penempatan peserta magang, titik koordinat GPS presensi, dan pemakaian ruangan')

@push('styles')
<style>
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
        max-width: 540px;
        width: 100%;
        margin: 40px auto;
        padding: 28px;
        box-shadow: 0 24px 48px -12px rgba(7, 25, 20, 0.25);
        border: 1px solid var(--line);
        position: relative;
    }

    .peserta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 9px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: var(--radius-full);
        font-size: 11.5px;
        font-weight: 600;
        color: var(--text-main);
        margin-right: 4px;
        margin-bottom: 4px;
    }
</style>
@endpush

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <div>
        <h2 style="font-size:20px;">Data Master Ruangan & Penempatan Peserta Magang</h2>
        <p class="lead" style="font-size:12.5px; margin-top:2px;">Setiap ruangan menjadi titik acuan presensi GPS serta penempatan lokasi kerja peserta magang.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <button type="button" class="btn btn-sm btn-ghost" onclick="document.getElementById('modalAssignPeserta').style.display='block'">
            <i class="bi bi-person-plus me-1"></i> Atur Penempatan Peserta
        </button>
        <button type="button" class="btn btn-sm btn-ghost" onclick="document.getElementById('modalBooking').style.display='block'">
            <i class="bi bi-calendar-plus me-1"></i> Booking Ruangan
        </button>
        <a href="{{ route('admin.ruangan.create') }}" class="btn btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Ruangan Baru
        </a>
    </div>
</div>

<!-- Daftar Master Ruangan & Penempatan Peserta -->
<div class="card" style="margin-bottom:28px;">
    <div class="card-head">
        <div>
            <h2>Daftar Ruangan & Jumlah Peserta Magang</h2>
            <p style="font-size:12px; color:var(--muted); margin-top:2px;">Pemetaan lokasi ruangan kerja & titik acuan validasi presensi GPS</p>
        </div>
        <span class="tag gold">{{ $ruangans->count() }} Ruangan Terdaftar</span>
    </div>

    @if ($ruangans->isEmpty())
        <div class="empty">
            <strong>Belum Ada Master Ruangan Terdaftar</strong>
            Tambahkan ruangan pertama Anda untuk menentukan penempatan peserta & koordinat presensi.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Nama Ruangan & Lokasi</th>
                        <th>Kapasitas Ruangan</th>
                        <th style="min-width:240px;">Peserta Magang & Jumlah</th>
                        <th>Titik GPS & Radius</th>
                        <th style="text-align:center;">Presensi GPS</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ruangans as $r)
                        @php
                            $pesertaAktifRuangan = $r->pesertaMagangsAktif ?? $r->pesertaMagangs->where('status', 'aktif');
                            $totalSiswaAktif = $pesertaAktifRuangan->count();
                            $kapasitas = $r->kapasitas ?? 20;
                            $sisaSlot = max(0, $kapasitas - $totalSiswaAktif);
                            $persenKapasitas = min(100, round(($totalSiswaAktif / $kapasitas) * 100));
                            $sekolahGroup = $pesertaAktifRuangan->groupBy(function($item) {
                                return trim($item->institusi) ?: 'Umum / Mandiri';
                            });
                            $jumlahSekolah = $sekolahGroup->count();
                        @endphp
                        <tr>
                            <td>
                                <strong style="font-size:14.5px; color:var(--ink);">{{ $r->nama_ruangan }}</strong>
                                <div style="font-size:12px; color:var(--muted); margin-top:2px;"><i class="bi bi-geo-alt-fill text-muted me-1"></i>{{ $r->lokasi ?? 'Gedung Inovindo' }}</div>
                                @if ($r->deskripsi)
                                    <div style="font-size:11.5px; color:var(--muted); margin-top:2px;">{{ Str::limit($r->deskripsi, 50) }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; justify-content:space-between; align-items:baseline;">
                                    <strong>{{ $totalSiswaAktif }} / {{ $kapasitas }} Siswa Aktif</strong>
                                    <span style="font-size:11px; color:{{ $sisaSlot > 0 ? '#059669' : '#dc2626' }}; font-weight:700;">
                                        {{ $sisaSlot > 0 ? "(Sisa {$sisaSlot} Slot)" : "Penuh" }}
                                    </span>
                                </div>
                                <div class="iv-progress" style="margin-top:6px; height:6px;">
                                    <span style="width:{{ $persenKapasitas }}%; background: {{ $persenKapasitas >= 90 ? 'var(--danger)' : 'var(--primary)' }};"></span>
                                </div>
                                <div style="font-size:11px; color:var(--muted); margin-top:4px;">
                                    {{ $r->fasilitas ?? 'AC, WiFi, Meja Kerja' }}
                                </div>
                            </td>
                            <td>
                                <!-- Status Kuota Sekolah (Maksimal 2 Sekolah) -->
                                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:6px;">
                                    <span class="iv-badge {{ $totalSiswaAktif > 0 ? 'iv-badge-green' : 'iv-badge-warn' }}">
                                        <i class="bi bi-people-fill me-1"></i>{{ $totalSiswaAktif }} Siswa Aktif
                                    </span>
                                    <span class="iv-badge {{ $jumlahSekolah >= 2 ? 'iv-badge-warn' : 'iv-badge-blue' }}" style="font-size:11px;">
                                        <i class="bi bi-building me-1"></i>{{ $jumlahSekolah }} / 2 Sekolah
                                    </span>
                                </div>

                                <!-- Rincian Sekolah yang menempati -->
                                @if ($jumlahSekolah > 0)
                                    <div style="display:flex; flex-wrap:wrap; gap:4px; margin-bottom:8px;">
                                        @foreach ($sekolahGroup as $namaSekolah => $items)
                                            <span style="font-size:11px; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; padding:2px 8px; border-radius:6px; font-weight:600;">
                                                <i class="bi bi-mortarboard-fill me-1"></i>{{ Str::limit($namaSekolah, 24) }} ({{ $items->count() }})
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Rincian Nama Siswa Aktif -->
                                @if ($pesertaAktifRuangan->isNotEmpty())
                                    <div style="display:flex; flex-wrap:wrap; gap:4px; max-width:320px;">
                                        @foreach ($pesertaAktifRuangan as $pm)
                                            <span class="peserta-pill" title="{{ $pm->institusi ?? 'Institusi' }}">
                                                <i class="bi bi-person me-1"></i>{{ $pm->nama }}
                                                <span style="font-size:10px; color:var(--muted);">({{ $pm->program ?? 'Magang' }})</span>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="font-size:12px; color:var(--muted);">Belum ada siswa aktif di ruangan ini</span>
                                @endif
                            </td>
                            <td>
                                @if ($r->latitude && $r->longitude)
                                    <a href="https://www.google.com/maps?q={{ $r->latitude }},{{ $r->longitude }}" target="_blank" class="iv-badge iv-badge-blue" title="Buka koordinat di Maps">
                                        <i class="bi bi-geo-alt-fill me-1"></i>{{ number_format($r->latitude, 4) }}, {{ number_format($r->longitude, 4) }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                    <div style="font-size:11px; color:var(--muted); margin-top:4px;">Radius Geofence: <strong>{{ $r->radius_meter ?? 50 }}m</strong></div>
                                @else
                                    <span class="iv-badge iv-badge-warn">Belum diatur GPS</span>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                <span style="font-family:'Outfit',sans-serif; font-size:16px; font-weight:700; color:var(--ink);">{{ $r->absensis_count ?? 0 }}</span>
                                <div style="font-size:11px; color:var(--muted);">Check-in GPS</div>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex; gap:6px;">
                                    <a href="{{ route('admin.ruangan.edit', $r) }}" class="btn btn-sm btn-ghost">Edit</a>
                                    <form action="{{ route('admin.ruangan.destroy', $r) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ruangan ini?');" style="display:inline;">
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
    @endif
</div>

<!-- Kalender & Jadwal Pemakaian Ruangan -->
<div class="card">
    <div class="card-head">
        <div>
            <h2>Jadwal & Booking Pemakaian Ruangan</h2>
            <p class="lead" style="font-size:12.5px; margin-top:2px;">Mengoordinasikan kegiatan magang (briefing, workshop, review tugas) agar terhindar dari bentrok jadwal.</p>
        </div>
        <button type="button" class="btn btn-sm" onclick="document.getElementById('modalBooking').style.display='block'">
            + Booking Ruangan
        </button>
    </div>

    @if ($jadwals->isEmpty())
        <div class="empty">
            <strong>Belum Ada Jadwal Pemakaian Ruangan</strong>
            Gunakan tombol "+ Booking Ruangan" untuk menjadwalkan kegiatan briefing atau presentasi magang.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Ruangan</th>
                        <th>Kegiatan</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Penanggung Jawab</th>
                        <th>Status Agenda</th>
                        <th>Keterangan</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwals as $j)
                        @php
                            $statusK = $j->status_kegiatan;
                        @endphp
                        <tr style="{{ $statusK === 'selesai' ? 'background:#f0fdf4;' : ($statusK === 'berlangsung' ? 'background:#fef2f2;' : '') }}">
                            <td>
                                <strong>{{ $j->ruangan->nama_ruangan ?? '-' }}</strong>
                            </td>
                            <td>
                                <strong style="color:var(--jade);">{{ $j->judul_kegiatan }}</strong>
                            </td>
                            <td>
                                <div><strong>{{ $j->tanggal->format('d M Y') }}</strong></div>
                                <div style="font-size:11.5px; color:var(--muted); font-variant-numeric:tabular-nums;">
                                    <i class="bi bi-clock me-1"></i>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB
                                </div>
                            </td>
                            <td>{{ $j->penanggung_jawab ?? ($j->user->name ?? 'Admin') }}</td>
                            <td>
                                @if ($statusK === 'selesai')
                                    <span class="iv-badge iv-badge-green" style="font-weight:700; background:#dcfce7; color:#15803d; border-color:#86efac;">
                                        <i class="bi bi-check2-circle me-1"></i> Selesai (Acara Berakhir)
                                    </span>
                                @elseif ($statusK === 'berlangsung')
                                    <span class="iv-badge iv-badge-danger" style="font-weight:700;">
                                        <i class="bi bi-record-circle-fill text-danger me-1"></i> Sedang Berlangsung
                                    </span>
                                @elseif ($statusK === 'hari_ini')
                                    <span class="iv-badge iv-badge-warn" style="font-weight:700;">
                                        <i class="bi bi-clock-fill text-warning me-1"></i> Hari Ini
                                    </span>
                                @else
                                    <span class="iv-badge iv-badge-blue" style="font-weight:700;">
                                        <i class="bi bi-calendar-event me-1"></i> Terjadwal
                                    </span>
                                @endif
                            </td>
                            <td style="font-size:12px; color:var(--muted);">{{ $j->keterangan ?? '-' }}</td>
                            <td style="text-align:right;">
                                <form action="{{ route('admin.ruangan.jadwal.destroy', $j) }}" method="POST" onsubmit="return confirm('Batalkan jadwal booking ini?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--danger);">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Modal Atur Penempatan Peserta Magang ke Ruangan (Mendukung Multi-Select Banyak Peserta) -->
<div id="modalAssignPeserta" class="modal-overlay">
    <div class="modal-dialog" style="max-width: 600px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
            <div>
                <h3 style="font-family:'Outfit',sans-serif; font-size:20px; font-weight:700; color:var(--ink);">Atur Penempatan Ruangan Peserta Magang</h3>
                <p style="font-size:12.5px; color:var(--muted); margin-top:2px;">Pilih satu atau banyak peserta magang sekaligus (dapat memilih hingga 10+ orang) untuk dialokasikan ke lokasi ruangan tugas.</p>
            </div>
            <button type="button" onclick="document.getElementById('modalAssignPeserta').style.display='none'" style="border:none; background:none; font-size:20px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.ruangan.assign-peserta') }}">
            @csrf
            
            <!-- Filter & Auto Select Berdasarkan Kampus / Sekolah (Institusi) -->
            <div class="iv-form-group" style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:14px; margin-bottom:18px;">
                <label style="color:#166534; font-size:13px; font-weight:700; margin-bottom:6px; display:block;">
                    <i class="bi bi-mortarboard-fill me-1"></i> Filter &amp; Pilih Otomatis Berdasarkan Kampus / Sekolah (Institusi):
                </label>
                
                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                    <select id="selectKampusFilter" class="iv-input" style="flex-grow:1; background:#ffffff;" onchange="handleKampusSelectChange()">
                        <option value="all">-- Semua Kampus / Sekolah (Tampilkan Semua) --</option>
                        @php
                            $institusiList = collect($pesertaAktif ?? [])->pluck('institusi')->filter()->unique()->values();
                        @endphp
                        @foreach ($institusiList as $inst)
                            @php
                                $countInst = collect($pesertaAktif ?? [])->where('institusi', $inst)->count();
                            @endphp
                            <option value="{{ $inst }}">{{ $inst }} ({{ $countInst }} Peserta)</option>
                        @endforeach
                    </select>

                    <button type="button" class="btn btn-sm" style="background:#047857; color:#fff; white-space:nowrap; padding:9px 14px;" onclick="autoSelectByKampus()">
                        <i class="bi bi-check-all me-1"></i> Centang Semua dari Kampus Ini
                    </button>
                </div>

                @if ($institusiList->count() > 0)
                    <div style="margin-top:10px; display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                        <span style="font-size:11px; font-weight:700; color:#15803d;">Pintasan Kampus:</span>
                        @foreach ($institusiList as $inst)
                            <button type="button" onclick="quickSelectKampus('{{ addslashes($inst) }}')" style="border:1px solid #a7f3d0; background:#ffffff; color:#047857; border-radius:16px; padding:2px 10px; font-size:11px; font-weight:600; cursor:pointer; transition:all 0.2s ease;">
                                <i class="bi bi-mortarboard me-1"></i> {{ $inst }} ({{ collect($pesertaAktif ?? [])->where('institusi', $inst)->count() }})
                            </button>
                        @endforeach
                    </div>
                @endif

                <div style="font-size:11.5px; color:#15803d; margin-top:8px;">
                    <i class="bi bi-info-circle me-1"></i> Memilih nama kampus (misal: <em>Politeknik Negeri Padang</em>) akan menyaring daftar peserta dan menekan tombol di atas akan <strong>otomatis mencentang seluruh peserta</strong> dari kampus tersebut!
                </div>
            </div>

            <div class="iv-form-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <label style="margin-bottom:0;">Pilih Peserta Magang (Checklist Multi-Select) <span style="color:var(--danger)">*</span></label>
                    <div style="display:flex; gap:6px;">
                        <button type="button" class="btn btn-sm btn-ghost" style="padding:2px 8px; font-size:11px;" onclick="toggleSelectAllPeserta(true)"><i class="bi bi-check2-square me-1"></i> Pilih Semua (Tampil)</button>
                        <button type="button" class="btn btn-sm btn-ghost" style="padding:2px 8px; font-size:11px;" onclick="toggleSelectAllPeserta(false)"><i class="bi bi-square me-1"></i> Hapus Pilihan</button>
                    </div>
                </div>

                <div style="max-height:240px; overflow-y:auto; border:1.5px solid var(--line); border-radius:var(--radius); padding:10px; background:#f8fafc; display:flex; flex-direction:column; gap:6px;">
                    @forelse ($pesertaAktif ?? [] as $pa)
                        <label class="peserta-item-label" data-institusi="{{ $pa->institusi }}" style="display:flex; align-items:center; gap:10px; padding:8px 12px; background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; cursor:pointer; font-size:13px; transition:all 0.2s ease;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='#e2e8f0'">
                            <input type="checkbox" name="peserta_magang_ids[]" value="{{ $pa->id }}" class="peserta-checkbox" onchange="updateAssignCount()" style="width:16px; height:16px; accent-color:var(--primary);">
                            <div style="flex-grow:1;">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <strong><i class="bi bi-person me-1"></i> {{ $pa->nama }}</strong>
                                    <span style="font-size:11px; background:#e0f2fe; color:#0369a1; padding:2px 8px; border-radius:12px; font-weight:700;">
                                        <i class="bi bi-mortarboard me-1"></i> {{ $pa->institusi }}
                                    </span>
                                </div>
                                <div style="font-size:11.5px; color:var(--muted); margin-top:2px;">
                                    Program: <strong>{{ $pa->program ?? 'General' }}</strong> &bull; <i class="bi bi-geo-alt me-1"></i> Ruangan Saat Ini: <strong style="color:var(--ink);">{{ $pa->ruangan->nama_ruangan ?? 'Belum Ada Penempatan' }}</strong>
                                </div>
                            </div>
                        </label>
                    @empty
                        <div style="text-align:center; padding:14px; font-size:13px; color:var(--muted);">
                            Belum ada peserta magang aktif terdaftar.
                        </div>
                    @endforelse
                </div>
                <div style="font-size:11.5px; color:var(--muted); margin-top:6px; display:flex; justify-content:space-between; align-items:center;">
                    <span><i class="bi bi-lightbulb me-1"></i> Centang beberapa peserta magang untuk memindahkan mereka sekaligus secara bersamaan.</span>
                    <span class="iv-badge iv-badge-green" style="font-weight:700;">Terpilih: <strong id="assignCountBadge">0</strong> Orang</span>
                </div>
            </div>

            <div class="iv-form-group">
                <label>Pilih Ruangan Penempatan Target <span style="color:var(--danger)">*</span></label>
                <div style="font-size:12px; color:#0369a1; background:#e0f2fe; padding:8px 12px; border-radius:8px; margin-bottom:8px; border:1px solid #bae6fd;">
                    <i class="bi bi-info-circle-fill me-1"></i> <strong>Ketentuan Kapasitas &amp; Asal Sekolah:</strong> Data otomatis berdasarkan total siswa aktif. 1 ruangan maksimal dapat diisi oleh <strong>2 sekolah/kampus</strong> dengan catatan kapasitas ruangan mencukupi.
                </div>
                <select name="ruangan_id" class="iv-input">
                    <option value="">-- Lepaskan Penempatan Ruangan (Kosongkan) --</option>
                    @foreach ($ruangans as $r)
                        @php
                            $aktifCount = $r->pesertaMagangsAktif ? $r->pesertaMagangsAktif->count() : $r->pesertaMagangs->where('status', 'aktif')->count();
                            $sekolahUnique = ($r->pesertaMagangsAktif ?? $r->pesertaMagangs->where('status', 'aktif'))->pluck('institusi')->filter()->unique()->count();
                            $sisaKapasitas = max(0, ($r->kapasitas ?? 20) - $aktifCount);
                        @endphp
                        <option value="{{ $r->id }}">
                            {{ $r->nama_ruangan }} — {{ $aktifCount }}/{{ $r->kapasitas }} Siswa Aktif (Sisa: {{ $sisaKapasitas }} slot) | {{ $sekolahUnique }}/2 Sekolah Terisi
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalAssignPeserta').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm">
                    <i class="bi bi-floppy me-1"></i> Simpan Penempatan (<span id="assignBtnCount">0</span> Peserta)
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function handleKampusSelectChange() {
        const selectedInst = document.getElementById('selectKampusFilter').value;
        const labels = document.querySelectorAll('.peserta-item-label');
        
        labels.forEach(label => {
            const inst = label.getAttribute('data-institusi');
            if (selectedInst === 'all' || inst === selectedInst) {
                label.style.display = 'flex';
            } else {
                label.style.display = 'none';
            }
        });
    }

    function autoSelectByKampus() {
        const selectedInst = document.getElementById('selectKampusFilter').value;
        const checkboxes = document.querySelectorAll('.peserta-checkbox');
        
        checkboxes.forEach(cb => {
            const label = cb.closest('.peserta-item-label');
            const inst = label.getAttribute('data-institusi');
            
            if (selectedInst === 'all' || inst === selectedInst) {
                cb.checked = true;
            }
        });
        
        updateAssignCount();
    }

    function quickSelectKampus(instName) {
        const select = document.getElementById('selectKampusFilter');
        if (select) {
            select.value = instName;
            handleKampusSelectChange();
            autoSelectByKampus();
        }
    }

    function toggleSelectAllPeserta(checked) {
        document.querySelectorAll('.peserta-item-label').forEach(label => {
            if (label.style.display !== 'none') {
                const cb = label.querySelector('.peserta-checkbox');
                if (cb) cb.checked = checked;
            }
        });
        updateAssignCount();
    }

    function updateAssignCount() {
        const count = document.querySelectorAll('.peserta-checkbox:checked').length;
        const badge = document.getElementById('assignCountBadge');
        const btnCount = document.getElementById('assignBtnCount');
        if (badge) badge.innerText = count;
        if (btnCount) btnCount.innerText = count;
    }
</script>
@endpush

<!-- Modal Booking Ruangan -->
<div id="modalBooking" class="modal-overlay">
    <div class="modal-dialog">
        <h3 style="font-family:'Outfit',sans-serif; font-size:20px; font-weight:700; margin-bottom:14px; color:var(--ink);">Booking / Jadwalkan Ruangan</h3>
        <form method="POST" action="{{ route('admin.ruangan.jadwal.store') }}">
            @csrf
            <div class="iv-form-group">
                <label>Pilih Ruangan <span style="color:var(--danger)">*</span></label>
                <select name="ruangan_id" required class="iv-input">
                    @foreach ($ruangans as $r)
                        <option value="{{ $r->id }}">{{ $r->nama_ruangan }} (Kapasitas: {{ $r->kapasitas }} Orang)</option>
                    @endforeach
                </select>
            </div>

            <div class="iv-form-group">
                <label>Nama Kegiatan / Keperluan <span style="color:var(--danger)">*</span></label>
                <input type="text" name="judul_kegiatan" required class="iv-input" placeholder="Misal: Review Proyek Web Mingguan">
            </div>

            <div class="iv-form-group">
                <label>Tanggal Pelaksanaan <span style="color:var(--danger)">*</span></label>
                <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="iv-input">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="iv-form-group">
                    <label>Jam Mulai <span style="color:var(--danger)">*</span></label>
                    <input type="time" name="jam_mulai" required value="09:00" class="iv-input">
                </div>
                <div class="iv-form-group">
                    <label>Jam Selesai <span style="color:var(--danger)">*</span></label>
                    <input type="time" name="jam_selesai" required value="11:30" class="iv-input">
                </div>
            </div>

            <div class="iv-form-group">
                <label>Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab" value="{{ auth()->user()->name }}" class="iv-input">
            </div>

            <div class="iv-form-group">
                <label>Keterangan Tambahan</label>
                <textarea name="keterangan" class="iv-input" rows="2" placeholder="Catatan fasilitas khusus atau agenda..."></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalBooking').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm">Simpan Jadwal Booking</button>
            </div>
        </form>
    </div>
</div>

@endsection
