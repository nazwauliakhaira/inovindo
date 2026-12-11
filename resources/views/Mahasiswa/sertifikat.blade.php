@extends('layouts.app')

@section('title', 'Sertifikat Saya')
@section('subtitle', 'Unduh sertifikat kelulusan program magang Anda')

@section('content')

<div style="max-width:800px;">

    @forelse ($sertifikats as $s)
        <div class="card" style="display:flex; justify-content:space-between; align-items:center; padding:24px; margin-bottom:16px; border-left:4px solid var(--primary);">
            <div>
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
                    <h3 style="font-size:18px; font-weight:700; color:var(--text-main); margin:0;">Sertifikat Kelulusan Program Magang</h3>
                    <span class="iv-badge iv-badge-green">Terverifikasi</span>
                </div>
                <div style="font-size:13px; color:var(--text-muted); margin-bottom:4px;">
                    Nomor Sertifikat: <strong style="color:var(--text-main); font-family:monospace;">{{ $s->nomor_sertifikat }}</strong>
                </div>
                <div style="font-size:13px; color:var(--text-muted);">
                    Tanggal Terbit: {{ \Carbon\Carbon::parse($s->tanggal_terbit)->format('d F Y') }}
                </div>
            </div>
            
            <a href="{{ $s->file_pdf }}" target="_blank" class="btn" style="display:inline-flex; align-items:center; gap:8px;">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Unduh PDF
            </a>
        </div>
    @empty
        <div style="text-align:center; padding:50px 20px; background:var(--surface); border:1px dashed var(--line); border-radius:var(--radius);">
            <div style="font-size:48px; margin-bottom:16px; color:var(--text-muted);">🎓</div>
            <h3 style="font-size:16px; font-weight:600; color:var(--text-main); margin-bottom:8px;">Sertifikat belum tersedia</h3>
            <p style="font-size:14px; color:var(--text-muted); max-width:400px; margin:0 auto; line-height:1.6;">
                Sertifikat akan diterbitkan dan tersedia di halaman ini setelah Anda menyelesaikan seluruh program magang dan memenuhi semua persyaratan kelulusan.
            </p>
        </div>
    @endforelse

</div>

@endsection


