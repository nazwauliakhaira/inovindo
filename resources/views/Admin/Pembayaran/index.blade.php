@extends('layouts.app')

@section('title', 'Manajemen Pembayaran')
@section('subtitle', 'Buat tagihan dan validasi pembayaran peserta')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <h2 style="font-size:20px;">Daftar Tagihan</h2>
        <p class="lead" style="font-size:13px; margin-top:2px;">Pantau status pembayaran peserta magang.</p>
    </div>

    <button type="button" class="btn btn-sm" onclick="document.getElementById('modalTagihan').style.display='block'">
        + Buat Tagihan Baru
    </button>
</div>

<div class="card">
    <div class="iv-table-wrap">
        <table class="iv-table">
            <thead>
                <tr>
                    <th>Peserta</th>
                    <th>Nama Tagihan</th>
                    <th>Nominal</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tagihans as $t)
                    <tr>
                        <td>
                            <strong>{{ $t->user->pesertaMagang->nama ?? $t->user->name }}</strong>
                            <div style="font-size:12px; color:var(--text-muted);">{{ $t->user->pesertaMagang->program ?? '-' }}</div>
                        </td>
                        <td>{{ $t->nama_tagihan }}</td>
                        <td style="font-variant-numeric:tabular-nums; font-weight:600;">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                        <td>{{ $t->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->format('d M Y') : '-' }}</td>
                        <td>
                            @if($t->status === 'lunas')
                                <span class="iv-badge iv-badge-green">Lunas</span>
                            @else
                                <span class="iv-badge iv-badge-warn">Menunggu Pembayaran</span>
                            @endif
                        </td>
                        <td>
                            @if($t->status !== 'lunas')
                                <form method="POST" action="{{ route('admin.pembayaran.markAsPaid', $t->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-ghost" onclick="return confirm('Tandai tagihan ini sebagai Lunas?')">✓ Lunas</button>
                                </form>
                            @else
                                <span style="color:var(--success); font-size:18px;">✓</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:var(--text-muted); padding:30px;">Belum ada tagihan yang dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Buat Tagihan -->
<div id="modalTagihan" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); backdrop-filter:blur(4px); z-index:100; align-items:center; justify-content:center;">
    <div style="background:#fff; width:100%; max-width:400px; border-radius:var(--radius); padding:24px; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <h3 style="font-size:18px; font-weight:700; margin-bottom:16px;">Buat Tagihan Baru</h3>
        <form method="POST" action="{{ route('admin.pembayaran.store') }}">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Peserta Magang</label>
                <select name="user_id" required style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->pesertaMagang->program ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Nama Tagihan</label>
                <input type="text" name="nama_tagihan" required placeholder="Misal: Biaya Administrasi" style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Nominal (Rp)</label>
                <input type="number" name="nominal" required min="0" placeholder="350000" style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; margin-bottom:4px;">Jatuh Tempo (Opsional)</label>
                <input type="date" name="tanggal_jatuh_tempo" style="width:100%; padding:8px; border:1px solid var(--line); border-radius:var(--radius-sm);">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalTagihan').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-sm">Buat Tagihan</button>
            </div>
        </form>
    </div>
</div>

@endsection
