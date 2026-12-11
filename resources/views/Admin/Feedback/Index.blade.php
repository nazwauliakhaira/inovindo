@extends('layouts.app')

@section('title', 'Manajemen Masukan & Feedback')
@section('subtitle', 'Pusat evaluasi aspirasi, masukan, dan kepuasan peserta magang Inovindo Academy')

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
    .metric-accent-gold::before    { background: linear-gradient(90deg, #b45309, #f59e0b); }
    .metric-accent-blue::before    { background: linear-gradient(90deg, #0284c7, #38bdf8); }
    .metric-accent-purple::before  { background: linear-gradient(90deg, #7c3aed, #a855f7); }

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
        background: rgba(7, 25, 20, 0.6);
        backdrop-filter: blur(8px);
        z-index: 100;
        overflow-y: auto;
        padding: 40px 20px;
    }

    .modal-dialog {
        background: #ffffff;
        border-radius: var(--radius-xl);
        max-width: 580px;
        width: 100%;
        margin: 40px auto;
        padding: 28px;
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
        <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Total Masukan Masuk</div>
        <div class="metric-val" style="color:var(--jade);">{{ $totalFeedback }}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Suara & aspirasi peserta</div>
    </div>

    <div class="metric-card metric-accent-gold">
        <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Belum Ditindaklanjuti</div>
        <div class="metric-val" style="color:var(--gold);">{{ $totalBelumDibaca }}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Memerlukan respon admin</div>
    </div>

    <div class="metric-card metric-accent-blue">
        <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Sudah Ditindaklanjuti</div>
        <div class="metric-val" style="color:#0284c7;">{{ $totalDitindaklanjuti }}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Tanggapan telah terkirim</div>
    </div>

    <div class="metric-card metric-accent-purple">
        <div style="font-size:12.5px; color:var(--muted); font-weight:600;">Rating Rata-rata</div>
        <div class="metric-val" style="color:#7c3aed;">★ {{ $avgRating }} <span style="font-size:14px; color:var(--muted);">/ 5</span></div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Indeks kepuasan magang</div>
    </div>
</div>

<!-- Filter & Tabel Masukan -->
<div class="card">
    <div class="card-head">
        <div>
            <h2>Daftar Masukan & Feedback Peserta Magang</h2>
            <p class="lead" style="font-size:12.5px; margin-top:2px;">Evaluasi masukan untuk peningkatan kualitas bimbingan, fasilitas, dan kurikulum Inovindo Academy.</p>
        </div>
        <span class="tag gold">{{ $feedbacks->total() }} Rekaman</span>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.feedback.index') }}" style="display:flex; flex-wrap:wrap; gap:12px; margin-bottom:20px; align-items:flex-end;">
        <div style="flex:1; min-width:180px;">
            <label style="font-size:12.5px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Cari Peserta / Isi Pesan</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..." class="iv-input">
        </div>

        <div style="width:200px;">
            <label style="font-size:12.5px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Kategori</label>
            <select name="kategori" class="iv-input">
                <option value="">Semua Kategori</option>
                <option value="Program Magang" {{ request('kategori') == 'Program Magang' ? 'selected' : '' }}>Program Magang</option>
                <option value="Ruangan & Fasilitas" {{ request('kategori') == 'Ruangan & Fasilitas' ? 'selected' : '' }}>Ruangan & Fasilitas</option>
                <option value="Sistem Absensi" {{ request('kategori') == 'Sistem Absensi' ? 'selected' : '' }}>Sistem Absensi</option>
                <option value="Mentor & Bimbingan" {{ request('kategori') == 'Mentor & Bimbingan' ? 'selected' : '' }}>Mentor & Bimbingan</option>
                <option value="Tugas & Proyek" {{ request('kategori') == 'Tugas & Proyek' ? 'selected' : '' }}>Tugas & Proyek</option>
                <option value="Lainnya" {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        <div style="width:180px;">
            <label style="font-size:12.5px; font-weight:600; color:var(--muted); display:block; margin-bottom:4px;">Status</label>
            <select name="status" class="iv-input">
                <option value="">Semua Status</option>
                <option value="terkirim" {{ request('status') == 'terkirim' ? 'selected' : '' }}>Belum Balas</option>
                <option value="ditindaklanjuti" {{ request('status') == 'ditindaklanjuti' ? 'selected' : '' }}>Ditindaklanjuti</option>
            </select>
        </div>

        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn btn-sm" style="padding:10px 16px;">Filter</button>
            <a href="{{ route('admin.feedback.index') }}" class="btn btn-sm btn-ghost" style="padding:10px 14px;">Reset</a>
        </div>
    </form>

    @if ($feedbacks->isEmpty())
        <div class="empty">
            <strong>Belum Ada Masukan Diterima</strong>
            Masukan yang dikirim peserta magang melalui portal akan tampil di sini.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Kategori & Rating</th>
                        <th>Isi Masukan / Saran</th>
                        <th>Tanggal Kirim</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($feedbacks as $fb)
                        <tr>
                            <td>
                                @if ($fb->is_anonim)
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div style="width:32px; height:32px; border-radius:50%; background:#e2e8f0; color:#475569; display:grid; place-items:center; font-size:14px;">
                                            🔒
                                        </div>
                                        <div>
                                            <strong>Pengirim Anonim</strong>
                                            <div style="font-size:11px; color:var(--muted);">Identitas Disembunyikan</div>
                                        </div>
                                    </div>
                                @else
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div style="width:32px; height:32px; border-radius:50%; background:var(--jade-light); color:var(--jade); display:grid; place-items:center; font-family:'Outfit',sans-serif; font-size:13px; font-weight:700;">
                                            {{ strtoupper(substr($fb->user->name ?? 'P', 0, 1)) }}
                                        </div>
                                        <div>
                                            <strong>{{ $fb->user->name ?? 'Peserta' }}</strong>
                                            <div style="font-size:11.5px; color:var(--muted);">
                                                {{ $fb->peserta->institusi ?? $fb->user->email }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="iv-badge iv-badge-blue">{{ $fb->kategori }}</span>
                                <div style="color:#f59e0b; font-size:13px; margin-top:4px;">{{ str_repeat('★', $fb->rating) }}</div>
                            </td>
                            <td style="max-width:320px;">
                                <div style="font-size:13px; line-height:1.5; color:var(--ink); white-space:pre-line;">
                                    {{ Str::limit($fb->pesan, 150) }}
                                </div>
                                @if ($fb->balasan_admin)
                                    <div style="margin-top:6px; font-size:11.5px; color:#15803d; background:#f0fdf4; padding:6px 10px; border-radius:6px; border:1px solid #bbf7d0;">
                                        💬 <strong>Balasan Admin:</strong> {{ Str::limit($fb->balasan_admin, 100) }}
                                    </div>
                                @endif
                            </td>
                            <td style="font-size:12px; color:var(--muted);">
                                {{ $fb->created_at->format('d M Y') }}
                                <div style="font-size:11px;">{{ $fb->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td>
                                @if ($fb->status === 'ditindaklanjuti')
                                    <span class="iv-badge iv-badge-green">Ditindaklanjuti</span>
                                @else
                                    <span class="iv-badge iv-badge-warn">Belum Dibalas</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex; gap:6px;">
                                    <button type="button" class="btn btn-sm btn-ghost" onclick="openModalBalas({{ $fb->id }}, '{{ addslashes($fb->pesan) }}', '{{ addslashes($fb->balasan_admin ?? '') }}')">
                                        💬 {{ $fb->balasan_admin ? 'Edit Balasan' : 'Balas' }}
                                    </button>
                                    <form action="{{ route('admin.feedback.destroy', $fb) }}" method="POST" onsubmit="return confirm('Hapus masukan ini?');" style="display:inline;">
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
            {{ $feedbacks->links() }}
        </div>
    @endif
</div>

<!-- Modal Balas Feedback -->
<div id="modalBalas" class="modal-overlay">
    <div class="modal-dialog">
        <h3 style="font-family:'Outfit',sans-serif; font-size:20px; font-weight:700; margin-bottom:14px; color:var(--ink);">Tanggapi / Balas Masukan Peserta</h3>
        
        <div style="background:#f8fafc; border:1px solid var(--line); padding:12px 16px; border-radius:var(--radius); margin-bottom:16px;">
            <strong style="font-size:12px; color:var(--muted); display:block; margin-bottom:4px;">Pesan Masukan Peserta:</strong>
            <p id="modalPesanView" style="font-size:13.5px; color:var(--ink); line-height:1.5; margin:0; white-space:pre-line;"></p>
        </div>

        <form id="formBalas" method="POST" action="">
            @csrf
            <div class="iv-form-group">
                <label for="balasan_admin">Tanggapan / Tindak Lanjut Admin <span style="color:var(--danger)">*</span></label>
                <textarea id="modalBalasanInput" name="balasan_admin" rows="5" required placeholder="Tuliskan apresiasi, penjelasan, atau solusi tindak lanjut..." class="iv-input"></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalBalas').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm">Simpan & Kirim Balasan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openModalBalas(id, pesan, balasanExisting) {
        document.getElementById('modalPesanView').innerText = pesan;
        document.getElementById('modalBalasanInput').value = balasanExisting;
        document.getElementById('formBalas').action = '/admin/feedback/' + id + '/balas';
        document.getElementById('modalBalas').style.display = 'block';
    }
</script>
@endpush
