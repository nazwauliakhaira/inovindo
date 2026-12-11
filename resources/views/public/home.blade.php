<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inovindo Academy — Pusat Pengembangan Talenta Magang</title>
<link rel="icon" href="{{ asset('images/logo.jpeg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>

  :root{
    --navy:#0e2a4d;
    --navy-2:#153c6e;
    --green:#2c9c5c;
    --green-dark:#1d7a46;
    --cream:#f6f4ee;
    --ink:#182230;
    --muted:#5c6b78;
    --line:#e1e0d8;
    --tint:#eaf1eb;
  }

  *{ box-sizing:border-box; }
  html{ scroll-behavior:smooth; }
  body{
    margin:0;
    font-family:'Inter', sans-serif;
    color:var(--ink);
    background:var(--cream);
    line-height:1.55;
  }
  h1,h2,h3{
    font-family:'Fraunces', serif;
    color:var(--navy);
    margin:0;
    letter-spacing:-0.01em;
  }
  a{ text-decoration:none; color:inherit; }
  img{ max-width:100%; display:block; }
  .wrap{ max-width:1140px; margin:0 auto; padding:0 28px; }

  /* ---------- NAV ---------- */
  header.site{
    position:sticky; top:0; z-index:50;
    background:rgba(246,244,238,.92);
    backdrop-filter:blur(6px);
    border-bottom:1px solid var(--line);
  }
  .nav{
    display:flex; align-items:center; justify-content:space-between;
    padding:16px 0;
  }
  .brand{ display:flex; align-items:center; gap:12px; }
  .brand img{ width:40px; height:40px; border-radius:50%; object-fit:cover; }
  .brand span{
    font-family:'Fraunces', serif;
    font-weight:600;
    font-size:19px;
    color:var(--navy);
  }
  .nav-links{ display:flex; align-items:center; gap:34px; }
  .nav-links a{
    font-size:15px; font-weight:500; color:var(--navy-2);
    transition:color .15s;
  }
  .nav-links a:hover{ color:var(--green-dark); }
  .nav-cta{ display:flex; gap:10px; }
  .btn{
    display:inline-block; padding:10px 22px; border-radius:8px;
    font-weight:600; font-size:14.5px; border:1.5px solid transparent;
    transition:transform .15s ease, box-shadow .15s ease, background .15s;
  }
  .btn:active{ transform:translateY(1px); }
  .btn-primary{ background:var(--green); color:#fff; }
  .btn-primary:hover{ background:var(--green-dark); }
  .btn-ghost{ border-color:var(--navy-2); color:var(--navy-2); }
  .btn-ghost:hover{ background:var(--navy-2); color:#fff; }

  /* ---------- HERO ---------- */
  .hero{ position:relative; overflow:hidden; padding:76px 0 90px; }
  .hero-grid{
    display:grid; grid-template-columns:1.05fr .95fr; gap:50px; align-items:center;
  }
  .eyebrow-badge{
    display:inline-flex; align-items:center; gap:8px;
    background:var(--tint); color:var(--green-dark);
    padding:7px 14px; border-radius:100px; font-size:13.5px; font-weight:600;
    border:1px solid #d3e6d8;
  }
  .eyebrow-badge .dot{ width:7px; height:7px; border-radius:50%; background:var(--green); }
  .hero h1{
    font-size:47px; line-height:1.12; font-weight:600; margin:22px 0 20px;
  }
  .hero p.lead{
    font-size:17.5px; color:var(--muted); max-width:480px; margin-bottom:32px;
  }
  .hero-actions{ display:flex; gap:14px; margin-bottom:38px; }
  .hero-stats{ display:flex; gap:36px; }
  .hero-stats .stat b{
    font-family:'Fraunces', serif; font-size:28px; color:var(--navy); display:block;
    font-weight:600;
  }
  .hero-stats .stat span{ font-size:13px; color:var(--muted); }

  .hero-visual{ position:relative; height:420px; }
  .disc{
    position:absolute; border-radius:50%;
  }
  .disc-blue{
    width:340px; height:340px; background:var(--navy-2);
    top:10px; left:40px;
  }
  .disc-green{
    width:340px; height:340px; background:var(--green);
    top:10px; left:40px;
    clip-path:polygon(100% 0, 100% 100%, 0 100%);
  }
  .hero-card{
    position:absolute; background:#fff; border-radius:14px;
    box-shadow:0 18px 40px rgba(14,42,77,.16);
    padding:16px 18px;
  }
  .hero-card.c1{ top:20px; right:0; width:220px; }
  .hero-card.c2{ bottom:26px; left:0; width:230px; }
  .hero-card .label{ font-size:12px; color:var(--muted); margin-bottom:4px; }
  .hero-card .value{ font-family:'Fraunces', serif; font-size:22px; color:var(--navy); font-weight:600; }
  .hero-card .bar{ height:6px; border-radius:4px; background:var(--tint); margin-top:10px; overflow:hidden; }
  .hero-card .bar i{ display:block; height:100%; background:var(--green); }

  /* ---------- PROGRAM / JOURNEY ---------- */
  .section{ padding:78px 0; }
  .section-head{ max-width:600px; margin-bottom:48px; }
  .section-head .kicker{ color:var(--green-dark); font-weight:600; font-size:14px; }
  .section-head h2{ font-size:33px; font-weight:600; margin-top:8px; }
  .section-head p{ color:var(--muted); margin-top:12px; font-size:16px; }

  .journey{ display:flex; flex-direction:column; }
  .journey-row{
    display:grid; grid-template-columns:80px 1fr; gap:24px;
    padding:28px 0; border-top:1px solid var(--line);
    align-items:flex-start;
  }
  .journey-row:last-child{ border-bottom:1px solid var(--line); }
  .journey-num{
    font-family:'Fraunces', serif; font-size:34px; color:#c9d6c9; font-weight:600;
  }
  .journey-body h3{ font-size:20px; font-weight:600; margin-bottom:8px; }
  .journey-body p{ color:var(--muted); font-size:15px; max-width:640px; }

  /* ---------- BERITA ---------- */
  .berita-section{ background:var(--navy); }
  .berita-section .section-head .kicker{ color:#9fd8b3; }
  .berita-section .section-head h2{ color:#fff; }
  .berita-section .section-head p{ color:#b9c6d6; }

  .berita-layout{ display:grid; grid-template-columns:1.2fr 1fr; gap:0; background:#fff; border-radius:16px; overflow:hidden; }
  .berita-feature{ padding:34px; border-right:1px solid var(--line); }
  .berita-feature .tag{
    display:inline-block; background:var(--tint); color:var(--green-dark);
    font-size:12.5px; font-weight:600; padding:5px 12px; border-radius:100px; margin-bottom:16px;
  }
  .berita-feature h3{ font-size:25px; font-weight:600; margin-bottom:12px; line-height:1.25; }
  .berita-feature p{ color:var(--muted); font-size:15px; margin-bottom:18px; }
  .berita-meta{ display:flex; gap:16px; font-size:13px; color:var(--muted); margin-bottom:18px; }
  .berita-list{ display:flex; flex-direction:column; }
  .berita-list a.item{
    padding:26px 32px; border-bottom:1px solid var(--line);
    display:flex; flex-direction:column; gap:8px;
  }
  .berita-list a.item:last-child{ border-bottom:none; }
  .berita-list .tag-sm{ font-size:12px; font-weight:600; color:var(--green-dark); }
  .berita-list h4{ font-family:'Fraunces', serif; font-size:17px; font-weight:600; color:var(--navy); line-height:1.3; }
  .berita-list .date{ font-size:12.5px; color:var(--muted); }
  .read-link{ font-weight:600; color:var(--green-dark); font-size:14.5px; }

  .empty-berita{ padding:60px 34px; text-align:center; color:var(--muted); }

  /* ---------- CTA ---------- */
  .cta-band{
    background:var(--green); border-radius:20px; padding:52px 56px;
    display:flex; align-items:center; justify-content:space-between; gap:30px;
  }
  .cta-band h2{ color:#fff; font-size:28px; font-weight:600; max-width:460px; }
  .cta-band p{ color:#e3f3e7; margin-top:8px; }
  .cta-band .btn-primary{ background:#fff; color:var(--green-dark); }
  .cta-band .btn-primary:hover{ background:#eafbef; }

  /* ---------- FOOTER ---------- */
  footer{ background:var(--navy); color:#c7d3e0; padding:50px 0 26px; margin-top:20px; }
  .footer-grid{ display:grid; grid-template-columns:1.4fr 1fr 1fr; gap:40px; padding-bottom:30px; border-bottom:1px solid rgba(255,255,255,.12); }
  .footer-brand{ display:flex; align-items:center; gap:10px; margin-bottom:14px; }
  .footer-brand img{ width:34px; height:34px; border-radius:50%; }
  .footer-brand span{ font-family:'Fraunces', serif; color:#fff; font-size:17px; font-weight:600; }
  footer p{ font-size:14px; color:#a9b7c7; max-width:320px; }
  footer h4{ color:#fff; font-size:14.5px; margin-bottom:14px; font-family:'Inter'; }
  footer ul{ list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px; }
  footer ul a{ font-size:14px; color:#a9b7c7; }
  footer ul a:hover{ color:#fff; }
  .footer-bottom{ padding-top:22px; font-size:13px; color:#8296ab; display:flex; justify-content:space-between; }

  @media (max-width:900px){
    .hero-grid{ grid-template-columns:1fr; }
    .hero-visual{ display:none; }
    .footer-grid{ grid-template-columns:1fr; }
    .berita-layout{ grid-template-columns:1fr; }
    .berita-feature{ border-right:none; border-bottom:1px solid var(--line); }
    .cta-band{ flex-direction:column; text-align:center; }
    .nav-links{ display:none; }
    .hero h1{ font-size:34px; }
  }
</style>
</head>
<body>

<header class="site">
  <div class="wrap nav">
    <a href="{{ url('/') }}" class="brand">
      <img src="{{ asset('images/logo.jpeg') }}" alt="Inovindo Academy">
      <span>Inovindo Academy</span>
    </a>
    <nav class="nav-links">
      <a href="#program">Program</a>
      <a href="#berita">Berita</a>
      <a href="#tentang">Tentang</a>
    </nav>
    <div class="nav-cta">
      <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
      <a href="{{ route('register') }}" class="btn btn-primary">Daftar Magang</a>
    </div>
  </div>
</header>

<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow-badge"><span class="dot"></span>Penerimaan peserta magang dibuka</span>
      <h1>Tempat talenta muda tumbuh jadi profesional siap kerja.</h1>
      <p class="lead">Inovindo Academy mengelola seluruh perjalanan magang — dari presensi, briefing mingguan, hingga penilaian performa — dalam satu sistem yang transparan bagi peserta dan pembimbing.</p>
      <div class="hero-actions">
        <a href="{{ route('register') }}" class="btn btn-primary">Daftar Magang Sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-ghost">Masuk ke Akun</a>
      </div>
      <div class="hero-stats">
        <div class="stat"><b>120+</b><span>Peserta magang dibina</span></div>
        <div class="stat"><b>18</b><span>Program & divisi aktif</span></div>
        <div class="stat"><b>94%</b><span>Tingkat kehadiran rata-rata</span></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="disc disc-blue"></div>
      <div class="disc disc-green"></div>
      <div class="hero-card c1">
        <div class="label">Performa Minggu Ini</div>
        <div class="value">92.4</div>
        <div class="bar"><i style="width:92%"></i></div>
      </div>
      <div class="hero-card c2">
        <div class="label">Kehadiran Hari Ini</div>
        <div class="value">38 / 40</div>
        <div class="bar"><i style="width:95%"></i></div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="program">
  <div class="wrap">
    <div class="section-head">
      <span class="kicker">Alur Program</span>
      <h2>Empat tahap perjalanan setiap peserta</h2>
      <p>Sistem kami mengikuti peserta magang dari hari pertama mendaftar hingga menerima sertifikat kelulusan.</p>
    </div>
    <div class="journey">
      <div class="journey-row">
        <div class="journey-num">01</div>
        <div class="journey-body">
          <h3>Pendaftaran & Seleksi</h3>
          <p>Calon peserta mengajukan permintaan magang secara daring, memilih divisi dan periode, lalu diseleksi oleh tim pembimbing.</p>
        </div>
      </div>
      <div class="journey-row">
        <div class="journey-num">02</div>
        <div class="journey-body">
          <h3>Onboarding & Briefing</h3>
          <p>Peserta yang diterima mengikuti briefing pembukaan, mengenal ruangan kerja, dan menerima penugasan awal dari mentor.</p>
        </div>
      </div>
      <div class="journey-row">
        <div class="journey-num">03</div>
        <div class="journey-body">
          <h3>Magang Berjalan</h3>
          <p>Presensi harian, pengerjaan tugas, dan briefing mingguan tercatat otomatis sehingga performa dapat dipantau kapan saja.</p>
        </div>
      </div>
      <div class="journey-row">
        <div class="journey-num">04</div>
        <div class="journey-body">
          <h3>Evaluasi & Sertifikasi</h3>
          <p>Di akhir periode, peserta menerima penilaian menyeluruh, umpan balik, dan sertifikat resmi dari Inovindo Academy.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section berita-section" id="berita">
  <div class="wrap">
    <div class="section-head">
      <span class="kicker">Kabar Terbaru</span>
      <h2>Berita &amp; Pengumuman</h2>
      <p>Informasi terbaru seputar kegiatan, prestasi, dan pengumuman dari Inovindo Academy.</p>
    </div>

    @if($beritas->isEmpty())
      <div class="berita-layout">
        <div class="empty-berita" style="grid-column:1/-1;">
          Belum ada berita yang dipublikasikan saat ini. Silakan kembali lagi nanti.
        </div>
      </div>
    @else
      @php $utama = $beritas->first(); $lainnya = $beritas->skip(1); @endphp
      <div class="berita-layout">
        <div class="berita-feature">
          <span class="tag">{{ $utama->kategori }}</span>
          <h3>{{ $utama->judul }}</h3>
          <div class="berita-meta">
            <span>{{ optional($utama->tanggal_terbit)->translatedFormat('d F Y') }}</span>
            <span>{{ $utama->penulis }}</span>
          </div>
          <p>{{ $utama->ringkasan }}</p>
          <a href="{{ route('public.berita', $utama->slug) }}" class="read-link">Baca selengkapnya</a>
        </div>
        <div class="berita-list">
          @forelse($lainnya as $b)
            <a href="{{ route('public.berita', $b->slug) }}" class="item">
              <span class="tag-sm">{{ $b->kategori }}</span>
              <h4>{{ $b->judul }}</h4>
              <span class="date">{{ optional($b->tanggal_terbit)->translatedFormat('d F Y') }}</span>
            </a>
          @empty
          @endforelse
        </div>
      </div>
    @endif
  </div>
</section>

<section class="section" id="tentang">
  <div class="wrap">
    <div class="cta-band">
      <div>
        <h2>Siap memulai perjalanan magangmu bersama kami?</h2>
        <p>Buat akun, ajukan permintaan magang, dan pantau perkembanganmu dari satu dashboard.</p>
      </div>
      <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang</a>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <img src="{{ asset('images/logo.jpeg') }}" alt="Inovindo Academy">
          <span>Inovindo Academy</span>
        </div>
        <p>Program pengembangan talenta magang PT Inovindo — membina peserta dari onboarding hingga sertifikasi dengan sistem pemantauan yang transparan.</p>
      </div>
      <div>
        <h4>Navigasi</h4>
        <ul>
          <li><a href="#program">Program</a></li>
          <li><a href="#berita">Berita</a></li>
          <li><a href="{{ route('login') }}">Masuk</a></li>
          <li><a href="{{ route('register') }}">Daftar</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul>
          <li>info@inovindoacademy.co.id</li>
          <li>+62 21 0000 0000</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} PT Inovindo. Seluruh hak cipta dilindungi.</span>
      <span>Inovindo Academy</span>
    </div>
  </div>
</footer>

</body>
</html>
