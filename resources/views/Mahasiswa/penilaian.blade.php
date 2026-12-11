@extends('layouts.app')

@section('title', 'Hasil Penilaian')
@section('subtitle', 'Penilaian transparan berbasis rekam aktivitas riil dan supervisi pembimbing')

@section('content')

<section class="card" style="max-width:880px;">

    <div class="card-head">
        <h2>Indikator Penilaian Periode Berjalan</h2>
        <span class="tag">Data Riil Aktivitas</span>
    </div>

    @foreach ($penilaians ?? [] as $p)
        <div style="margin-bottom:22px; padding-bottom:14px; border-bottom:1px solid var(--line);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; font-size:14px; margin-bottom:8px;">
                <div>
                    <b style="font-weight:700; font-size:15px; color:var(--ink);">{{ $p['aspek'] }}</b>
                    <span style="font-size:12.5px; color:var(--muted); display:block; margin-top:2px;">
                        📌 {{ $p['keterangan'] }}
                    </span>
                </div>
                <div style="text-align:right;">
                    <span style="font-family:'Outfit',sans-serif; font-weight:800; font-size:18px; color:var(--ink);">
                        {{ $p['status_label'] ?? ($p['nilai'] . '%') }}
                    </span>
                </div>
            </div>

            <div style="height:9px; border-radius:999px; background:#e2e8f0; overflow:hidden;">
                <i style="display:block; height:100%; width:{{ min(100, max(0, $p['nilai'])) }}%; background:linear-gradient(90deg, #10b981, #166b51); border-radius:999px;"></i>
            </div>
        </div>
    @endforeach

    <p class="lead" style="font-size:13px; color:var(--muted); margin-top:16px; padding-top:12px;">
        📌 <em>Seluruh indikator di atas dihitung 100% secara otomatis dari riwayat presensi GPS, nilai pengumpulan tugas proyek, serta review briefing dari pembimbing. Nilai akhir dan E-Sertifikat resmi akan terbit setelah periode magang berakhir.</em>
    </p>

</section>

@endsection
