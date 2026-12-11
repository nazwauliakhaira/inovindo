@extends('layouts.app')

@section('title', 'Evaluasi')
@section('subtitle', 'Catatan evaluasi berkala dan umpan balik dari pembimbing mentor')

@section('content')

<section class="card" style="max-width:880px;">

    <div class="card-head">
        <h2>Riwayat Evaluasi</h2>
        <span class="tag">{{ isset($evaluasis) ? $evaluasis->count() : 0 }} Catatan</span>
    </div>

    @if (isset($evaluasis) && $evaluasis->isNotEmpty())
        @foreach ($evaluasis as $item)
            <article style="padding:16px 0; border-bottom:1px solid var(--line);">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:6px;">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <b style="font-weight:600; font-size:14.5px;">{{ $item['judul'] }}</b>
                        <span class="iv-badge iv-badge-blue" style="font-size:11px;">{{ $item['kategori'] }}</span>
                    </div>
                    <span style="font-size:12.5px; color:var(--muted);">{{ $item['tanggal'] }}</span>
                </div>

                <p class="lead" style="margin-top:4px; font-size:13.5px; color:var(--ink);">{{ $item['isi'] }}</p>
            </article>
        @endforeach
    @else
        <div style="padding: 40px 20px; text-align: center;">
            <div style="font-size: 42px; margin-bottom: 12px; opacity: 0.7;">📝</div>
            <h3 style="font-size: 16px; font-weight: 700; color: var(--ink); margin-bottom: 6px;">Belum Ada Catatan Evaluasi</h3>
            <p style="font-size: 13.5px; color: var(--muted); max-width: 480px; margin: 0 auto; line-height: 1.5;">
                Pembimbing/mentor belum memberikan catatan evaluasi khusus untuk Anda. Catatan evaluasi akan muncul di sini seiring review aktivitas briefing, tugas harian, dan evaluasi bulanan magang Anda.
            </p>
        </div>
    @endif

</section>

@endsection
