<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $berita->judul }} — Inovindo Academy</title>
<link rel="icon" href="{{ asset('images/logo.jpeg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --navy:#0e2a4d; --navy-2:#153c6e; --green:#2c9c5c; --green-dark:#1d7a46;
    --cream:#f6f4ee; --ink:#182230; --muted:#5c6b78; --line:#e1e0d8; --tint:#eaf1eb;
  }
  *{ box-sizing:border-box; }
  body{ margin:0; font-family:'Inter', sans-serif; color:var(--ink); background:var(--cream); line-height:1.6; }
  h1,h2,h3{ font-family:'Fraunces', serif; color:var(--navy); margin:0; }
  a{ text-decoration:none; color:inherit; }
  .wrap{ max-width:800px; margin:0 auto; padding:0 28px; }

  header.site{ background:rgba(246,244,238,.92); backdrop-filter:blur(6px); border-bottom:1px solid var(--line); position:sticky; top:0; }
  .nav{ display:flex; align-items:center; justify-content:space-between; padding:16px 0; max-width:1140px; margin:0 auto; padding-left:28px; padding-right:28px; }
  .brand{ display:flex; align-items:center; gap:12px; }
  .brand img{ width:38px; height:38px; border-radius:50%; object-fit:cover; }
  .brand span{ font-family:'Fraunces', serif; font-weight:600; font-size:18px; color:var(--navy); }
  .btn{ display:inline-block; padding:9px 18px; border-radius:8px; font-weight:600; font-size:14px; border:1.5px solid var(--navy-2); color:var(--navy-2); }
  .btn:hover{ background:var(--navy-2); color:#fff; }

  .article-head{ padding:56px 0 20px; }
  .tag{ display:inline-block; background:var(--tint); color:var(--green-dark); font-size:12.5px; font-weight:600; padding:5px 12px; border-radius:100px; margin-bottom:16px; }
  .article-head h1{ font-size:36px; font-weight:600; line-height:1.2; margin-bottom:16px; }
  .meta{ display:flex; gap:16px; font-size:13.5px; color:var(--muted); }

  .article-body{ padding:26px 0 60px; font-size:17px; color:#2c3947; border-top:1px solid var(--line); margin-top:26px; }
  .article-body p{ margin:0 0 20px; }

  .related{ background:#fff; border-top:1px solid var(--line); padding:50px 0 70px; }
  .related h3{ font-size:22px; font-weight:600; margin-bottom:24px; }
  .related-list{ display:flex; flex-direction:column; }
  .related-list a{ padding:20px 0; border-bottom:1px solid var(--line); display:flex; flex-direction:column; gap:6px; }
  .related-list a:last-child{ border-bottom:none; }
  .related-list .tag-sm{ font-size:12px; font-weight:600; color:var(--green-dark); }
  .related-list h4{ font-family:'Fraunces', serif; font-size:16.5px; color:var(--navy); font-weight:600; }
  .related-list .date{ font-size:12.5px; color:var(--muted); }

  .back-link{ display:inline-block; margin:34px 0 0; font-size:14.5px; font-weight:600; color:var(--green-dark); }

  footer{ background:var(--navy); color:#a9b7c7; padding:28px 0; text-align:center; font-size:13px; }
</style>
</head>
<body>

<header class="site">
  <div class="nav">
    <a href="{{ url('/') }}" class="brand">
      <img src="{{ asset('images/logo.jpeg') }}" alt="Inovindo Academy">
      <span>Inovindo Academy</span>
    </a>
    <a href="{{ route('login') }}" class="btn">Masuk</a>
  </div>
</header>

<div class="wrap">
  <div class="article-head">
    <span class="tag">{{ $berita->kategori }}</span>
    <h1>{{ $berita->judul }}</h1>
    <div class="meta">
      <span>{{ optional($berita->tanggal_terbit)->translatedFormat('d F Y') }}</span>
      <span>{{ $berita->penulis }}</span>
    </div>
  </div>
  <div class="article-body">
    @foreach(explode("\n", $berita->konten) as $paragraf)
      @if(trim($paragraf) !== '')
        <p>{{ $paragraf }}</p>
      @endif
    @endforeach
    <a href="{{ url('/') }}#berita" class="back-link">← Kembali ke Beranda</a>
  </div>
</div>

@if($lainnya->isNotEmpty())
<div class="related">
  <div class="wrap">
    <h3>Berita Lainnya</h3>
    <div class="related-list">
      @foreach($lainnya as $b)
        <a href="{{ route('public.berita', $b->slug) }}">
          <span class="tag-sm">{{ $b->kategori }}</span>
          <h4>{{ $b->judul }}</h4>
          <span class="date">{{ optional($b->tanggal_terbit)->translatedFormat('d F Y') }}</span>
        </a>
      @endforeach
    </div>
  </div>
</div>
@endif

<footer>&copy; {{ date('Y') }} PT Inovindo. Seluruh hak cipta dilindungi.</footer>

</body>
</html>
