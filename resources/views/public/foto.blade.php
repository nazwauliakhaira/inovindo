@extends('layouts.public')

@section('title', 'Galeri Foto — Inovindo Academy')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="kicker">Galeri</div>
        <h1>Momen yang layak dikenang.</h1>
        <p>Dokumentasi kegiatan belajar, kolaborasi, proyek, dan kebersamaan peserta Inovindo Academy.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="gallery">
            @forelse($galeri as $item)
                <a href="{{ asset($item->gambar) }}" target="_blank">
                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}">
                    <div class="gallery-caption">
                        {{ $item->judul }}
                        <small style="display:block;font-weight:500;opacity:.8">{{ $item->kategori }}</small>
                    </div>
                </a>
            @empty
                <div class="program" style="grid-column:1/-1;text-align:center">Belum ada foto di database.</div>
            @endforelse
        </div>

        @if($galeri->hasPages())
            <div class="pagination">
                @if($galeri->onFirstPage())
                    <span>‹</span>
                @else
                    <a href="{{ $galeri->previousPageUrl() }}">‹</a>
                @endif

                @foreach($galeri->getUrlRange(1, $galeri->lastPage()) as $page => $url)
                    @if($page == $galeri->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($galeri->hasMorePages())
                    <a href="{{ $galeri->nextPageUrl() }}">›</a>
                @else
                    <span>›</span>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
