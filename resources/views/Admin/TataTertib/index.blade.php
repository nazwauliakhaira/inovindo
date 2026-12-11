@extends('layouts.app')

@section('title', 'Manajemen Tata Tertib Peserta')
@section('subtitle', 'Kelola pedoman disiplin, aturan kerja, dan ketentuan etika magang yang tampil di portal peserta')

@push('styles')
<style>
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(8px);
        z-index: 9999;
        overflow-y: auto;
        padding: 40px 20px;
    }
    .modal-dialog {
        background: #ffffff;
        border-radius: var(--radius);
        max-width: 580px;
        width: 100%;
        margin: 20px auto;
        padding: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border: 1px solid var(--line);
        position: relative;
    }
</style>
@endpush

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
    <div>
        <h2 style="font-size:20px; margin-bottom:4px;">Pedoman & Tata Tertib Peserta Magang</h2>
        <p class="lead" style="font-size:13px; margin:0;">Setiap tata tertib yang ditambahkan atau diubah di sini akan otomatis sinkron ke halaman Tata Tertib seluruh peserta magang.</p>
    </div>
    <div>
        <button type="button" class="btn btn-sm" onclick="bukaModalTambah()">
            ➕ Tambah Tata Tertib Baru
        </button>
    </div>
</div>

<!-- STATS SUMMARY -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-bottom:24px;">
    <div class="card" style="padding:16px 20px;">
        <div style="font-size:12px; color:var(--text-muted); font-weight:600;">TOTAL TATA TERTIB</div>
        <div style="font-size:26px; font-weight:800; color:var(--text-main); margin-top:4px;">{{ $totalRules }}</div>
        <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">Aturan terdaftar dalam sistem</div>
    </div>
    <div class="card" style="padding:16px 20px;">
        <div style="font-size:12px; color:var(--text-muted); font-weight:600;">STATUS AKTIF DI PESERTA</div>
        <div style="font-size:26px; font-weight:800; color:var(--primary-dark); margin-top:4px;">{{ $totalAktif }}</div>
        <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">Sedang tampil di portal magang</div>
    </div>
    <div class="card" style="padding:16px 20px;">
        <div style="font-size:12px; color:var(--text-muted); font-weight:600;">STATUS SINKRONISASI</div>
        <div style="font-size:26px; font-weight:800; color:#0284c7; margin-top:4px;">Real-Time</div>
        <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">Otomatis tayang tanpa reload</div>
    </div>
</div>

<!-- DAFTAR TATA TERTIB -->
<div class="card">
    <div class="card-head">
        <div>
            <h2>Daftar Tata Tertib & Ketentuan Disiplin</h2>
            <p style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">Atur urutan dan isi peraturan yang wajib dipatuhi peserta</p>
        </div>
        <span class="tag gold">{{ $rules->count() }} Poin Aturan</span>
    </div>

    @if ($rules->isEmpty())
        <div class="empty">
            <strong>Belum ada data tata tertib.</strong>
            Silakan klik tombol "+ Tambah Tata Tertib Baru" di atas untuk menambahkan aturan pertama.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th style="width:60px; text-align:center;">Urutan</th>
                        <th>Judul & Kategori Aturan</th>
                        <th style="min-width:320px;">Rincian Poin Tata Tertib</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rules as $r)
                        <tr>
                            <td style="text-align:center; font-weight:800; color:var(--text-muted);">
                                #{{ $r->urutan }}
                            </td>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <span style="font-size:20px;">{{ $r->icon ?? '📋' }}</span>
                                    <div>
                                        <strong style="font-size:14px; color:var(--text-main); display:block;">{{ $r->judul }}</strong>
                                        <span class="iv-badge iv-badge-blue" style="font-size:11px; margin-top:3px;">{{ $r->kategori }}</span>
                                    </div>
                                </div>
                                @if($r->deskripsi)
                                    <div style="font-size:11.5px; color:var(--text-muted); margin-top:6px; line-height:1.4;">
                                        {{ $r->deskripsi }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <ul style="margin:0; padding-left:18px; font-size:12.5px; color:var(--text-main); line-height:1.5;">
                                    @foreach ($r->poin_list as $poin)
                                        <li style="margin-bottom:4px;">{{ $poin }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td style="text-align:center;">
                                @if($r->is_aktif)
                                    <span class="iv-badge iv-badge-green">Aktif</span>
                                @else
                                    <span class="iv-badge iv-badge-warn">Non-Aktif</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex; gap:6px;">
                                    <button type="button" class="btn btn-sm btn-ghost btn-edit-rule"
                                        data-id="{{ $r->id }}"
                                        data-judul="{{ e($r->judul) }}"
                                        data-kategori="{{ e($r->kategori) }}"
                                        data-icon="{{ e($r->icon) }}"
                                        data-deskripsi="{{ e($r->deskripsi ?? '') }}"
                                        data-poin="{{ e($r->poin_poin) }}"
                                        data-urutan="{{ $r->urutan }}"
                                        data-aktif="{{ $r->is_aktif ? '1' : '0' }}">
                                        ✏️ Edit
                                    </button>
                                    <form action="{{ route('admin.tata-tertib.destroy', $r) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tata tertib ini?');" style="display:inline;">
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

<!-- MODAL TAMBAH TATA TERTIB -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <h3 style="font-size:17px; margin:0;">➕ Tambah Tata Tertib Baru</h3>
            <button type="button" onclick="tutupModal('modalTambah')" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--text-muted);">&times;</button>
        </div>
        <form action="{{ route('admin.tata-tertib.store') }}" method="POST">
            @csrf
            <div class="iv-form-group">
                <label>Judul Tata Tertib <span style="color:var(--danger)">*</span></label>
                <input type="text" name="judul" required placeholder="Contoh: Kehadiran & Ketepatan Waktu" class="iv-input">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="iv-form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" required placeholder="Contoh: Presensi & Kehadiran" class="iv-input" value="Presensi & Kehadiran">
                </div>
                <div class="iv-form-group">
                    <label>Icon Emoji</label>
                    <input type="text" name="icon" placeholder="Contoh: ⏰, 👔, 💼, 🚫" class="iv-input" value="📋">
                </div>
            </div>

            <div class="iv-form-group">
                <label>Deskripsi Singkat (Opsional)</label>
                <input type="text" name="deskripsi" placeholder="Penjelasan singkat latar belakang aturan" class="iv-input">
            </div>

            <div class="iv-form-group">
                <label>Poin-Poin Aturan <span style="color:var(--danger)">*</span> <small style="color:var(--text-muted);">(Pisahkan setiap aturan dengan baris baru / Enter)</small></label>
                <textarea name="poin_poin" rows="5" required placeholder="Contoh:&#10;Peserta wajib hadir sesuai jadwal.&#10;Datang tepat waktu pukul 09:00 WIB.&#10;Izin wajib konfirmasi ke pembimbing." class="iv-input"></textarea>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; align-items:center;">
                <div class="iv-form-group">
                    <label>Nomor Urutan</label>
                    <input type="number" name="urutan" class="iv-input" value="{{ $totalRules + 1 }}" min="1">
                </div>
                <div style="padding-top:14px;">
                    <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-size:13px;">
                        <input type="checkbox" name="is_aktif" value="1" checked>
                        <span>Langsung Aktifkan di Peserta</span>
                    </label>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost" onclick="tutupModal('modalTambah')">Batal</button>
                <button type="submit" class="btn">Simpan Tata Tertib</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT TATA TERTIB -->
<div class="modal-overlay" id="modalEdit">
    <div class="modal-dialog">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <h3 style="font-size:17px; margin:0;">✏️ Edit Tata Tertib</h3>
            <button type="button" onclick="tutupModal('modalEdit')" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--text-muted);">&times;</button>
        </div>
        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')
            <div class="iv-form-group">
                <label>Judul Tata Tertib <span style="color:var(--danger)">*</span></label>
                <input type="text" name="judul" id="edit_judul" required class="iv-input">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="iv-form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" id="edit_kategori" required class="iv-input">
                </div>
                <div class="iv-form-group">
                    <label>Icon Emoji</label>
                    <input type="text" name="icon" id="edit_icon" class="iv-input">
                </div>
            </div>

            <div class="iv-form-group">
                <label>Deskripsi Singkat</label>
                <input type="text" name="deskripsi" id="edit_deskripsi" class="iv-input">
            </div>

            <div class="iv-form-group">
                <label>Poin-Poin Aturan <span style="color:var(--danger)">*</span> <small style="color:var(--text-muted);">(Pisahkan setiap aturan dengan baris baru / Enter)</small></label>
                <textarea name="poin_poin" id="edit_poin_poin" rows="5" required class="iv-input"></textarea>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; align-items:center;">
                <div class="iv-form-group">
                    <label>Nomor Urutan</label>
                    <input type="number" name="urutan" id="edit_urutan" class="iv-input" min="1">
                </div>
                <div style="padding-top:14px;">
                    <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-size:13px;">
                        <input type="checkbox" name="is_aktif" id="edit_is_aktif" value="1">
                        <span>Status Aktif di Peserta</span>
                    </label>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost" onclick="tutupModal('modalEdit')">Batal</button>
                <button type="submit" class="btn">Perbarui Tata Tertib</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function bukaModalTambah() {
        document.getElementById('modalTambah').style.display = 'block';
    }

    function tutupModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const baseUrl = "{{ url('admin/tata-tertib') }}";
        const editButtons = document.querySelectorAll('.btn-edit-rule');

        editButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const judul = this.getAttribute('data-judul') || '';
                const kategori = this.getAttribute('data-kategori') || '';
                const icon = this.getAttribute('data-icon') || '📋';
                const deskripsi = this.getAttribute('data-deskripsi') || '';
                const poin = this.getAttribute('data-poin') || '';
                const urutan = this.getAttribute('data-urutan') || '1';
                const aktif = this.getAttribute('data-aktif') === '1';

                document.getElementById('formEdit').action = baseUrl + '/' + id;
                document.getElementById('edit_judul').value = judul;
                document.getElementById('edit_kategori').value = kategori;
                document.getElementById('edit_icon').value = icon;
                document.getElementById('edit_deskripsi').value = deskripsi;
                document.getElementById('edit_poin_poin').value = poin;
                document.getElementById('edit_urutan').value = urutan;
                document.getElementById('edit_is_aktif').checked = aktif;

                document.getElementById('modalEdit').style.display = 'block';
            });
        });
    });

    window.onclick = function(event) {
        if (event.target.classList.contains('modal-overlay')) {
            event.target.style.display = 'none';
        }
    };
</script>
@endpush

@endsection
