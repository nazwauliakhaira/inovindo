@extends('layouts.public')

@section('title', $item->judul . ' — Inovindo Academy')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="kicker">Berita</div>
        <p><a href="{{ route('berita') }}" style="color:var(--blue);font-weight:800">← Kembali ke semua berita</a></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <article class="article">
            <img class="article-cover" src="{{ asset($item->gambar ?: 'images/inovindo.jpeg') }}" alt="{{ $item->judul }}">
            <div class="article-body">
                <span class="tag">{{ $item->kategori }}</span>
                <h1>{{ $item->judul }}</h1>
                <div class="meta">{{ optional($item->tanggal_terbit)->translatedFormat('d F Y') }} • {{ $item->penulis }}</div>
                @if($item->ringkasan)
                    <p><strong>{{ $item->ringkasan }}</strong></p>
                @endif
                <div class="content-text">
                    {!! nl2br(e($item->isi)) !!}
                </div>
            </div>
        </article>
    </div>
</section>

@if($related->count())
<section class="section" style="padding-top:0">
    <div class="container">
        <div class="section-head">
            <div><div class="kicker">Baca juga</div><h2>Berita lainnya</h2></div>
        </div>
        <div class="grid-3">
            @foreach($related as $other)
                <article class="news-card">
                    <a href="{{ route('berita.detail', $other->slug) }}">
                        <img src="{{ asset($other->gambar ?: 'images/inovindo.jpeg') }}" alt="{{ $other->judul }}">
                    </a>
                    <div class="news-body">
                        <span class="tag">{{ $other->kategori }}</span>
                        <h3><a href="{{ route('berita.detail', $other->slug) }}">{{ $other->judul }}</a></h3>
                        <p>{{ \Illuminate\Support\Str::limit($other->ringkasan, 100) }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
