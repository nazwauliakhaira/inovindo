<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inovindo Academy')</title>
    <meta name="description" content="Inovindo Academy - Magang, pembelajaran berbasis proyek dan pengembangan skill digital.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root{
            --blue:#147bd1;
            --blue-dark:#07559c;
            --blue-soft:#eaf5ff;
            --green:#2bb673;
            --green-dark:#168653;
            --ink:#13263a;
            --muted:#6b7c8f;
            --line:#e8eef4;
            --white:#fff;
            --bg:#f7fbff;
            --shadow:0 18px 50px rgba(27,75,110,.10);
            --radius:24px;
        }

        *{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:Inter,Arial,sans-serif;color:var(--ink);background:var(--bg);line-height:1.6}
        a{text-decoration:none;color:inherit}
        img{max-width:100%;display:block}
        .container{width:min(1160px,92%);margin:auto}

        .top-strip{
            background:#0c3152;color:#dff1ff;font-size:12px;
            padding:8px 0;text-align:center
        }

        header{
            position:sticky;top:0;z-index:100;
            background:rgba(255,255,255,.94);
            backdrop-filter:blur(14px);
            border-bottom:1px solid rgba(230,237,244,.9)
        }
        .nav{
            min-height:76px;display:flex;align-items:center;justify-content:space-between;gap:20px
        }
        .brand{display:flex;align-items:center;gap:11px}
        .brand img{width:52px;height:52px;object-fit:contain}
        .brand strong{font-family:"Plus Jakarta Sans";font-size:18px;line-height:1;color:#12385a}
        .brand span{display:block;font-size:10px;color:var(--green);font-weight:800;letter-spacing:.4px;margin-top:3px}
        .nav-links{display:flex;align-items:center;gap:26px;font-size:14px;font-weight:700;color:#4d6073}
        .nav-links a{transition:.2s}
        .nav-links a:hover,.nav-links a.active{color:var(--blue)}
        .nav-actions{display:flex;align-items:center;gap:10px}
        .btn{
            display:inline-flex;align-items:center;justify-content:center;gap:8px;
            border:0;border-radius:12px;padding:12px 18px;font-weight:800;font-size:13px;
            cursor:pointer;transition:.2s
        }
        .btn:hover{transform:translateY(-2px)}
        .btn-primary{background:linear-gradient(135deg,var(--green),#42c989);color:#fff;box-shadow:0 10px 22px rgba(43,182,115,.20)}
        .btn-outline{border:1px solid #d9e6ef;color:#1e638f;background:#fff}
        .btn-blue{background:linear-gradient(135deg,var(--blue),#48a7ef);color:#fff;box-shadow:0 10px 24px rgba(20,123,209,.18)}

        .hero{
            position:relative;overflow:hidden;
            background:
                radial-gradient(circle at 88% 15%,rgba(255,255,255,.24) 0 90px,transparent 91px),
                radial-gradient(circle at 90% 20%,rgba(255,255,255,.12) 0 190px,transparent 191px),
                linear-gradient(135deg,#0878c9 0%,#16a6d9 52%,#23b978 130%);
            color:#fff
        }
        .hero:before,.hero:after{
            content:"";position:absolute;border:1px solid rgba(255,255,255,.16);border-radius:50%
        }
        .hero:before{width:520px;height:520px;right:-230px;top:-230px}
        .hero:after{width:340px;height:340px;left:-180px;bottom:-220px}
        .hero-inner{
            min-height:570px;display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:30px;position:relative;z-index:1
        }
        .eyebrow{
            display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.14);
            border:1px solid rgba(255,255,255,.25);padding:7px 12px;border-radius:999px;
            font-size:12px;font-weight:800;margin-bottom:18px
        }
        .hero h1{font-family:"Plus Jakarta Sans";font-size:clamp(38px,5vw,64px);line-height:1.05;letter-spacing:-2px;max-width:680px}
        .hero h1 span{color:#b9ffd9}
        .hero p{margin:22px 0 28px;max-width:610px;font-size:16px;color:#eefaff}
        .hero-actions{display:flex;gap:12px;flex-wrap:wrap}
        .hero .btn-outline{background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.4)}
        .hero-art{display:flex;justify-content:center;align-items:center}
        .hero-card{
            width:min(470px,100%);padding:15px;border-radius:32px;background:rgba(255,255,255,.14);
            border:1px solid rgba(255,255,255,.25);box-shadow:0 30px 80px rgba(0,0,0,.16);transform:rotate(2deg)
        }
        .hero-card img{width:100%;height:340px;object-fit:cover;border-radius:23px;background:#dff2ff}
        .floating{
            background:#fff;color:var(--ink);border-radius:17px;padding:12px 14px;box-shadow:var(--shadow);
            display:flex;align-items:center;gap:10px;font-size:12px;font-weight:800
        }
        .floating.one{position:absolute;right:10px;top:22%}
        .floating.two{position:absolute;left:0;bottom:12%}
        .dot-green{width:10px;height:10px;background:var(--green);border-radius:50%}

        .section{padding:82px 0}
        .section-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:32px}
        .section-head.center{display:block;text-align:center}
        .kicker{color:var(--green-dark);font-weight:800;font-size:12px;text-transform:uppercase;letter-spacing:1.4px;margin-bottom:8px}
        h2{font-family:"Plus Jakarta Sans";font-size:clamp(28px,3.5vw,42px);line-height:1.15;letter-spacing:-1px}
        .section-head p{max-width:600px;color:var(--muted);margin-top:9px}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}

        .program{
            background:#fff;border:1px solid var(--line);border-radius:22px;padding:25px;box-shadow:0 10px 30px rgba(30,70,100,.05);transition:.25s
        }
        .program:hover{transform:translateY(-7px);box-shadow:var(--shadow)}
        .program-icon{width:54px;height:54px;border-radius:17px;display:grid;place-items:center;font-size:24px;background:var(--blue-soft);margin-bottom:18px}
        .program:nth-child(2) .program-icon{background:#e9fff3}
        .program:nth-child(3) .program-icon{background:#fff4df}
        .program h3{font-size:18px;margin-bottom:7px}
        .program p{font-size:13px;color:var(--muted);margin-bottom:18px}
        .link{font-size:13px;font-weight:800;color:var(--blue)}

        .about{
            background:#fff;border-top:1px solid var(--line);border-bottom:1px solid var(--line)
        }
        .about-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:55px;align-items:center}
        .about-image{position:relative}
        .about-image img{height:430px;width:100%;object-fit:cover;border-radius:28px;box-shadow:var(--shadow)}
        .stat-box{
            position:absolute;right:-20px;bottom:25px;background:#fff;padding:18px 22px;border-radius:18px;box-shadow:var(--shadow)
        }
        .stat-box strong{font-size:25px;color:var(--blue)}
        .stat-box span{display:block;color:var(--muted);font-size:11px;font-weight:700}
        .checks{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:25px}
        .check{display:flex;gap:10px;font-size:13px;color:#4e6274;font-weight:600}
        .check b{color:var(--green)}

        .news-card{background:#fff;border:1px solid var(--line);border-radius:22px;overflow:hidden;box-shadow:0 10px 30px rgba(30,70,100,.05);transition:.25s}
        .news-card:hover{transform:translateY(-6px);box-shadow:var(--shadow)}
        .news-card img{width:100%;height:205px;object-fit:cover;background:#eaf5ff}
        .news-body{padding:20px}
        .tag{display:inline-block;background:#e9f7ff;color:var(--blue);padding:5px 9px;border-radius:999px;font-size:10px;font-weight:800}
        .news-body h3{font-size:17px;line-height:1.35;margin:12px 0 8px}
        .news-body p{font-size:12px;color:var(--muted)}
        .date{font-size:11px;color:#8a9aaa;margin-top:14px}

        .gallery{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
        .gallery a{overflow:hidden;border-radius:20px;position:relative;display:block}
        .gallery img{height:240px;width:100%;object-fit:cover;transition:.4s}
        .gallery a:hover img{transform:scale(1.07)}
        .gallery-caption{position:absolute;left:12px;right:12px;bottom:12px;background:rgba(0,0,0,.52);color:#fff;padding:9px 11px;border-radius:12px;font-size:11px;font-weight:700;backdrop-filter:blur(6px)}

        .cta{padding:70px 0}
        .cta-box{
            border-radius:30px;padding:55px;position:relative;overflow:hidden;color:#fff;
            background:linear-gradient(135deg,#0a66ae,#1597d4 60%,#23b878)
        }
        .cta-box:after{content:"";position:absolute;width:300px;height:300px;border-radius:50%;border:70px solid rgba(255,255,255,.08);right:-80px;top:-110px}
        .cta-box h2{max-width:650px}
        .cta-box p{max-width:620px;margin:13px 0 22px;color:#eaf8ff;font-size:14px}
        footer{background:#09253d;color:#d6e7f4;padding:55px 0 22px}
        .footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:35px}
        footer .brand strong{color:#fff}
        footer p{font-size:12px;color:#9eb4c6;margin-top:15px;max-width:360px}
        footer h4{color:#fff;margin-bottom:12px}
        footer a{display:block;font-size:12px;color:#9eb4c6;margin:8px 0}
        .copyright{border-top:1px solid rgba(255,255,255,.09);margin-top:35px;padding-top:18px;text-align:center;font-size:11px;color:#7891a5}

        .page-hero{background:linear-gradient(135deg,#eaf6ff,#f2fff8);padding:75px 0;border-bottom:1px solid var(--line)}
        .page-hero h1{font-family:"Plus Jakarta Sans";font-size:clamp(34px,4vw,50px);margin-bottom:10px}
        .page-hero p{color:var(--muted);max-width:680px}

        .article{background:#fff;border:1px solid var(--line);border-radius:25px;overflow:hidden;box-shadow:var(--shadow)}
        .article-cover{height:410px;width:100%;object-fit:cover}
        .article-body{padding:35px;max-width:900px}
        .article-body h1{font-family:"Plus Jakarta Sans";font-size:38px;line-height:1.2;margin:12px 0}
        .article-body .meta{color:#8798a8;font-size:12px;margin-bottom:25px}
        .article-body p{color:#52677a;margin:0 0 18px}
        .article-body .content-text{white-space:pre-line}

        .pagination{display:flex;justify-content:center;gap:7px;margin-top:35px}
        .pagination a,.pagination span{padding:8px 12px;border-radius:10px;background:#fff;border:1px solid var(--line);font-size:12px}
        .pagination .active{background:var(--blue);color:#fff;border-color:var(--blue)}

        @media(max-width:1000px){
            .nav-links{display:none}
            .hero-inner,.about-grid{grid-template-columns:1fr}
            .hero{padding:50px 0}
            .hero-art{margin-top:20px}
            .grid-4{grid-template-columns:repeat(2,1fr)}
            .footer-grid{grid-template-columns:2fr 1fr 1fr}
        }
        @media(max-width:700px){
            .nav-actions .btn-outline{display:none}
            .brand img{width:44px;height:44px}
            .brand strong{font-size:15px}
            .hero-inner{min-height:auto}
            .hero-card img{height:260px}
            .floating{display:none}
            .grid-3,.grid-4,.gallery,.checks{grid-template-columns:1fr}
            .section{padding:60px 0}
            .section-head{display:block}
            .about-image img{height:300px}
            .stat-box{right:10px}
            .cta-box{padding:35px 25px}
            .footer-grid{grid-template-columns:1fr 1fr}
            .article-cover{height:250px}
            .article-body{padding:23px}
            .article-body h1{font-size:28px}
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="top-strip"><i class="bi bi-stars me-1"></i> Belajar • Berkarya • Bertumbuh — Siap jadi versi terbaikmu?</div>

    <header>
        <div class="container nav">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Inovindo">
                <div><strong>inovindo</strong><span>digital • media</span></div>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('home') }}#program">Program</a>
                <a href="{{ route('home') }}#tentang">Tentang</a>
                <a href="{{ route('foto') }}" class="{{ request()->routeIs('foto') ? 'active' : '' }}">Galeri</a>
                <a href="{{ route('berita') }}" class="{{ request()->routeIs('berita*') ? 'active' : '' }}">Berita</a>
            </nav>

            <div class="nav-actions">
                @auth
                    <a class="btn btn-outline" href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}">Dashboard</a>
                @else
                    <a class="btn btn-outline" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    @yield('content')

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand">
                        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
                        <div><strong>inovindo</strong><span>digital • media</span></div>
                    </a>
                    <p>Inovindo Academy menghadirkan pengalaman belajar berbasis proyek, magang industri, pengembangan skill dan pembentukan karakter untuk menghadapi dunia kerja.</p>
                </div>
                <div>
                    <h4>Program</h4>
                    <a href="{{ route('home') }}#program">Magang</a>
                    <a href="{{ route('home') }}#program">Kursus</a>
                    <a href="{{ route('home') }}#program">Uji Kompetensi</a>
                </div>
                <div>
                    <h4>Eksplorasi</h4>
                    <a href="{{ route('foto') }}">Galeri Foto</a>
                    <a href="{{ route('berita') }}">Blog & Berita</a>
                    <a href="{{ route('home') }}#tentang">Tentang Kami</a>
                </div>
                <div>
                    <h4>Akun</h4>
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Daftar</a>
                    @auth
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}">Dashboard</a>
                    @endauth
                </div>
            </div>
            <div class="copyright">© {{ date('Y') }} Inovindo Academy. Dibuat untuk pembelajaran dan pengembangan talenta digital.</div>
        </div>
    </footer>
</body>
</html>
