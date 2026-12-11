@extends('layouts.app')

@section('title', 'Sertifikat Peserta')
@section('subtitle', 'Terbitkan dan kelola sertifikat kelulusan magang')

@section('content')

@if (session('success'))
    <div style="background:#dcfce7; color:#15803d; padding:12px 16px; border-radius:var(--radius-sm); margin-bottom:20px; font-weight:600; font-size:14px; border:1px solid #bbf7d0;">
        ✓ {{ session('success') }}
    </div>
@endif

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <h2 style="font-size:20px; font-weight:700; color:var(--text-main);">Daftar Sertifikat</h2>
        <p class="lead" style="font-size:13px; margin-top:2px; color:var(--text-muted);">Sertifikat digital yang telah diterbitkan untuk peserta.</p>
    </div>

    <button type="button" class="btn btn-sm" onclick="document.getElementById('modalSertifikat').style.display='flex'">
        + Terbitkan Sertifikat
    </button>
</div>

<div class="card">
    <div class="iv-table-wrap">
        <table class="iv-table">
            <thead>
                <tr>
                    <th>Peserta</th>
                    <th>Nomor Sertifikat</th>
                    <th>Tanggal Terbit</th>
                    <th>File Sertifikat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sertifikats as $s)
                    <tr>
                        <td>
                            <strong>{{ $s->user->pesertaMagang->nama ?? $s->user->name }}</strong>
                            <div style="font-size:12px; color:var(--text-muted);">{{ $s->user->pesertaMagang->program ?? '-' }}</div>
                        </td>
                        <td style="font-family:monospace; font-size:14px; color:var(--primary);">{{ $s->nomor_sertifikat }}</td>
                        <td>{{ \Carbon\Carbon::parse($s->tanggal_terbit)->format('d M Y') }}</td>
                        <td>
                            @if ($s->file_pdf)
                                <a href="{{ $s->file_pdf }}" target="_blank" class="btn btn-sm btn-ghost">Lihat PDF</a>
                            @else
                                <span style="font-size:12px; color:var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.sertifikat.destroy', $s->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--danger);" onclick="return confirm('Hapus sertifikat ini?')">✖ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--text-muted); padding:30px;">Belum ada sertifikat yang diterbitkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Terbitkan Sertifikat -->
<div id="modalSertifikat" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); backdrop-filter:blur(4px); z-index:100; align-items:center; justify-content:center;">
    <div style="background:#fff; width:100%; max-width:400px; border-radius:var(--radius); padding:24px; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <h3 style="font-size:18px; font-weight:700; margin-bottom:16px;">Terbitkan Sertifikat Baru</h3>
        <form method="POST" action="{{ route('admin.sertifikat.store') }}">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Peserta Magang</label>
                <select name="user_id" required style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->pesertaMagang->nama ?? $u->name }} ({{ $u->pesertaMagang->program ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Nomor Sertifikat</label>
                <input type="text" name="nomor_sertifikat" required placeholder="CERT-INV-001" style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Link URL File PDF</label>
                <input type="url" name="file_pdf" required placeholder="https://drive.google.com/..." style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
                <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">Masukkan tautan publik file PDF sertifikat (misal: Google Drive).</div>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Tanggal Terbit</label>
                <input type="date" name="tanggal_terbit" required value="{{ date('Y-m-d') }}" style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalSertifikat').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm">Terbitkan</button>
            </div>
        </form>
    </div>
</div>

@endsection


