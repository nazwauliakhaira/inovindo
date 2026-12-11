<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — Inovindo Academy</title>

    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Design System CSS -->
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Driver.js CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/driverjs/driver.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/driverjs/driver-theme.css') }}">

    <!-- Leaflet & Chart.js -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary:       #10b981; /* emerald-500 */
            --primary-dark:  #047857; /* emerald-700 */
            --primary-light: #ecfdf5; /* emerald-50 */
            --primary-glow:  rgba(16, 185, 129, 0.32);
            
            --sidebar-bg:    linear-gradient(180deg, #071712 0%, #0b241c 50%, #081119 100%);
            --sidebar-hover: rgba(255, 255, 255, 0.07);
            --sidebar-text:  #94a3b8; /* slate-400 */
            --sidebar-active:#ffffff;
            
            --surface:       #f6f9f8;
            --card:          #ffffff;
            --line:          #e2e8f0;
            
            --text-main:     #0f172a;
            --text-muted:    #64748b;
            
            --danger:        #ef4444;
            --danger-light:  #fef2f2;
            --warning:       #f59e0b;
            --warning-light: #fffbe6;
            --success:       #10b981;
            --success-light: #ecfdf5;
            
            --radius-sm:     10px;
            --radius:        16px;
            --radius-lg:     22px;
            --radius-full:   9999px;
            
            --shadow-sm:     0 2px 8px 0 rgba(15, 23, 42, 0.04);
            --shadow:        0 8px 24px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
            --shadow-hover:  0 16px 32px -4px rgba(15, 23, 42, 0.12);
            
            --sidebar-w:     265px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--surface);
            color: var(--text-main);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 {
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.015em;
        }

        a { color: inherit; text-decoration: none; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 60;
            box-shadow: 4px 0 20px rgba(0,0,0,0.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 24px;
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-logo-wrap {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #fff;
            overflow: hidden;
            flex: none;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
            display: grid;
            place-items: center;
        }

        .brand-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 17px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.01em;
        }

        .nav-group {
            padding: 22px 24px 8px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 800;
            color: #64748b;
        }

        .nav { list-style: none; padding: 0 14px; }

        .nav li { margin-bottom: 5px; }

        .nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 12px;
            color: var(--sidebar-text);
            font-weight: 500;
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .nav a:hover {
            background: var(--sidebar-hover);
            color: var(--sidebar-active);
            transform: translateX(3px);
        }

        .nav a[aria-current="page"] {
            background: linear-gradient(135deg, #A7C2CC 0%, #B7C497 50%, #5B663F 100%);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(91, 102, 63, 0.4);
            text-shadow: 0 1px 2px rgba(20, 30, 20, 0.45);
        }

        .nav a[aria-current="page"]:hover {
            background: linear-gradient(135deg, #A7C2CC 0%, #B7C497 50%, #5B663F 100%);
            color: #ffffff;
            transform: translateX(3px);
            box-shadow: 0 6px 18px rgba(91, 102, 63, 0.5);
        }

        .nav .ico {
            width: 22px;
            flex: none;
            text-align: center;
            font-size: 16px;
        }

        /* Topbar */
        .shell {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            box-shadow: var(--shadow-sm);
        }

        .topbar h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: var(--text-main);
        }

        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-left { display: flex; align-items: center; gap: 16px; }

        .who-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            padding: 6px 14px 6px 8px;
            border-radius: var(--radius-full);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-xs);
        }

        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A7C2CC 0%, #B7C497 50%, #5B663F 100%);
            color: #fff;
            display: grid; place-items: center;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(91, 102, 63, 0.35);
            text-shadow: 0 1px 2px rgba(20, 30, 20, 0.45);
            overflow: hidden;
        }

        .who-name { font-size: 13.5px; font-weight: 700; color: var(--text-main); }
        .who-role { font-size: 11px; font-weight: 600; color: var(--primary); text-transform: capitalize; }

        .menu-toggle { display: none; background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text-main); }

        .page { padding: 28px; flex: 1; }

        .page-foot {
            padding: 16px 24px;
            font-size: 13px;
            color: var(--text-muted);
            border-top: 1px solid var(--line);
            text-align: center;
        }

        /* Components */
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 24px;
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-hover);
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .card-head h2 { font-size: 17px; font-weight: 800; font-family: 'Outfit', sans-serif; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: var(--radius);
            background: linear-gradient(135deg, #A7C2CC 0%, #B7C497 50%, #5B663F 100%);
            color: #fff;
            font: inherit;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(91, 102, 63, 0.35);
            text-shadow: 0 1px 2px rgba(20, 30, 20, 0.45);
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn:hover {
            background: linear-gradient(135deg, #96b2bc 0%, #a4b285 50%, #4b5533 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(91, 102, 63, 0.45);
        }
        
        .btn-ghost {
            background: #fff;
            color: var(--text-main);
            border-color: var(--line);
            box-shadow: var(--shadow-sm);
        }
        .btn-ghost:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        }
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
        }

        .btn-sm { padding: 6px 14px; font-size: 12px; border-radius: var(--radius-sm); }

        /* Tables */
        .iv-table-wrap {
            overflow-x: auto;
            border-radius: var(--radius);
            border: 1px solid var(--line);
            background: #fff;
            box-shadow: var(--shadow-sm);
        }

        .iv-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
        }

        .iv-table th {
            background: #f8fafc;
            padding: 14px 18px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
            border-bottom: 2px solid var(--line);
        }

        .iv-table td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }
        .iv-table tr:last-child td { border-bottom: 0; }
        .iv-table tr:hover td { background: #f0fdf4; }

        /* Badges & Tags */
        .tag {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            font-size: 11.5px;
            font-weight: 700;
            background: #e2e8f0;
            color: #475569;
        }
        .tag.gold {
            background: #fffbe6;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .iv-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            font-size: 11.5px;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .iv-badge-green { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .iv-badge-blue { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .iv-badge-warn { background: #fffbe6; color: #b45309; border: 1px solid #fde68a; }
        .iv-badge-danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Forms */
        .iv-form-group { margin-bottom: 18px; }
        .iv-form-group label {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--text-main);
        }

        .iv-input, input[type="text"], input[type="email"], input[type="password"],
        input[type="number"], input[type="date"], input[type="time"], input[type="month"], select, textarea {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius);
            border: 1.5px solid var(--line);
            background: #fff;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
        }
        .iv-input:focus, input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        /* Tabs */
        .iv-tabs {
            display: flex;
            gap: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--line);
        }
        .iv-tab-btn {
            padding: 8px 0;
            border: none;
            background: transparent;
            font-family: inherit;
            font-weight: 500;
            font-size: 14px;
            color: var(--text-muted);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .iv-tab-btn.active, .iv-tab-btn:hover {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        /* Alerts */
        .alert-box {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-success { background: var(--success-light); color: var(--success); }
        .alert-warning { background: var(--warning-light); color: var(--warning); }
        .alert-danger  { background: var(--danger-light); color: var(--danger); }

        /* Mobile */
        .scrim {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            opacity: 0; pointer-events: none;
            transition: opacity .2s ease;
            z-index: 55;
        }
        @media (max-width: 1000px) {
            .sidebar { transform: translateX(-100%); transition: transform .2s ease; }
            body.nav-open .sidebar { transform: none; }
            .shell { margin-left: 0; }
            .menu-toggle { display: block; }
        /* Laravel Pagination Fix */
        nav[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle !important;
        }
        nav[role="navigation"] div.hidden {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 12px !important;
            flex-wrap: wrap !important;
        }
        nav[role="navigation"] a, nav[role="navigation"] span {
            padding: 6px 12px !important;
            border-radius: 4px !important;
            border: 1px solid var(--line) !important;
            font-size: 13px !important;
            color: var(--text-main) !important;
            background: #fff !important;
            text-decoration: none !important;
        }
        nav[role="navigation"] span[aria-current="page"] span {
            background: var(--primary) !important;
            color: #fff !important;
            border-color: var(--primary) !important;
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $user = auth()->user();
    $realRole = $user ? $user->role : null;
    
    // Pengguna non-admin (mahasiswa/peserta) SELALU berada di mode peserta magang
    if ($realRole !== 'admin') {
        $activeRole = $realRole ?? 'peserta';
        session(['active_role' => $activeRole]);
    } else {
        $activeRole = session('active_role', 'admin');
    }
    
    if ($activeRole === 'mahasiswa') { $activeRole = 'peserta'; }

    $isAdminView = ($realRole === 'admin') && ($activeRole === 'admin');

    $isApproved = true;
    if (!$isAdminView && $user) {
        $peserta = $user->pesertaMagang;
        $isApproved = ($realRole === 'admin') || ($peserta && (
            $peserta->status_pengajuan === 'Diterima' ||
            ($peserta->status === 'aktif' && ($peserta->status_pengajuan === null || $peserta->status_pengajuan === 'Diterima'))
        ));
    }

    $menu = $isAdminView
        ? [
            ['admin.dashboard',          'bi bi-speedometer2', 'Dashboard', false],
            ['admin.peserta.index',      'bi bi-person-check', 'Permintaan & ACC', false],
            ['admin.peserta.data',       'bi bi-people', 'Data Peserta Magang', false],
            ['admin.ruangan.index',      'bi bi-building', 'Ruangan & Lokasi', false],
            ['admin.absensi.index',      'bi bi-geo-alt', 'Data Presensi', false],
            ['admin.pengaturan.jam.index','bi bi-clock-history', 'Jam Operasional', false],
            ['admin.leaderboard.index',  'bi bi-trophy', 'Leaderboard', false],
            ['admin.performa.index',     'bi bi-lightning-charge', 'Evaluasi Performa', false],
            ['admin.briefing.index',     'bi bi-megaphone', 'Briefing Harian', false],
            ['admin.tugas.index',        'bi bi-briefcase', 'Manajemen Tugas', false],
            ['admin.tata-tertib.index',  'bi bi-journal-text', 'Tata Tertib', false],
            ['admin.sertifikat.index',   'bi bi-mortarboard', 'Sertifikat Kelulusan', false],
            ['admin.feedback.index',     'bi bi-chat-left-dots', 'Masukan & Feedback', false],
            ['admin.landing-page.index', 'bi bi-palette', 'CMS Landing Page', false],
            ['admin.report.attendance',  'bi bi-file-earmark-spreadsheet', 'Ekspor Laporan (CSV)', false],
          ]
        : [
            ['mahasiswa.dashboard',         'bi bi-house-door', 'Dashboard', !$isApproved],
            ['mahasiswa.profil',            'bi bi-person-circle', 'Profil Saya', false],
            ['mahasiswa.presensi',          'bi bi-geo-alt', 'Presensi', !$isApproved],
            ['mahasiswa.briefing.index',    'bi bi-megaphone', 'Briefing Harian', !$isApproved],
            ['mahasiswa.tugas',             'bi bi-card-checklist', 'Manajemen Tugas', !$isApproved],
            ['mahasiswa.leaderboard.index', 'bi bi-trophy', 'Leaderboard', !$isApproved],
            ['mahasiswa.performa.index',    'bi bi-lightning-charge', 'Performa Saya', !$isApproved],
            ['mahasiswa.penilaian',         'bi bi-bullseye', 'Hasil Penilaian', !$isApproved],
            ['mahasiswa.evaluasi',          'bi bi-clipboard-check', 'Evaluasi', !$isApproved],
            ['mahasiswa.feedback',          'bi bi-chat-left-dots', 'Feedback', !$isApproved],
            ['mahasiswa.permintaan',        'bi bi-file-earmark-text', 'Permintaan Magang', false],
            ['mahasiswa.sertifikat',        'bi bi-mortarboard', 'Sertifikat', !$isApproved],
          ];
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-logo-wrap">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" onerror="this.src='{{ asset('images/logo.png') }}'">
        </div>
        <div class="brand-name">Inovindo Academy</div>
    </div>

    <div class="nav-group">Menu Utama</div>

    <ul class="nav">
        @foreach ($menu as $item)
            @php
                $route = $item[0];
                $icon = $item[1];
                $label = $item[2];
                $isLocked = $item[3] ?? false;
            @endphp
            <li>
                <a href="{{ route($route) }}"
                   @if (request()->routeIs($route) || request()->routeIs($route . '.*')) aria-current="page" @endif
                   @if ($isLocked) style="opacity: 0.65;" title="Akses terkunci. Tunggu persetujuan (ACC) dari HRD Inovindo." @endif>
                    <span class="ico" aria-hidden="true"><i class="{{ $icon }}"></i></span>
                    <span>{{ $label }}</span>
                    @if ($isLocked)
                        <span style="margin-left: auto; font-size: 10px; background: rgba(239, 68, 68, 0.2); color: #ef4444; padding: 2px 6px; border-radius: 4px; font-weight: 700; white-space: nowrap;"><i class="bi bi-lock-fill"></i> ACC</span>
                    @elseif (!$isAdminView && $route === 'mahasiswa.permintaan' && !$isApproved)
                        <span style="margin-left: auto; font-size: 10px; background: rgba(234, 179, 8, 0.2); color: #f59e0b; padding: 2px 6px; border-radius: 4px; font-weight: 700; white-space: nowrap;"><i class="bi bi-lightning-fill"></i> Wajib</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

    <div class="nav-group">Sistem &amp; Informasi</div>
    <ul class="nav">
        @if (!$isAdminView)
            <li>
                <a href="{{ route('mahasiswa.tata-tertib') }}"
                   @if (request()->routeIs('mahasiswa.tata-tertib')) aria-current="page" @endif>
                    <span class="ico" aria-hidden="true"><i class="bi bi-journal-text"></i></span>
                    <span>Tata Tertib</span>
                </a>
            </li>
        @endif
        <li>
            <a href="{{ route('logout') }}">
                <span class="ico" aria-hidden="true"><i class="bi bi-box-arrow-right"></i></span>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>

<div class="scrim" id="scrim" aria-hidden="true"></div>

<div class="shell">
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <h1>@yield('title', 'Dashboard')</h1>
        </div>

        <div class="topbar-right">
            <button type="button" id="btn-start-portal-tour" onclick="window.startPortalTour && window.startPortalTour()" style="background:#0f172a; color:#ffffff; border:none; padding:7px 14px; border-radius:9999px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(15,23,42,0.16);">
                <i class="bi bi-compass-fill" style="color:#fde047;"></i> Panduan Alur
            </button>

            @if($realRole === 'admin')
                @if($isAdminView)
                    <a href="{{ route('switch-role', 'peserta') }}" class="btn btn-sm btn-ghost" style="border:1.5px dashed var(--primary); color:var(--primary-dark); padding:6px 14px;" title="Beralih ke tampilan portal Peserta Magang (disimpan persisten)">
                        <i class="bi bi-arrow-repeat me-1"></i> Mode Peserta Magang
                    </a>
                @else
                    <a href="{{ route('switch-role', 'admin') }}" class="btn btn-sm btn-danger" style="padding:6px 14px;" title="Kembali ke Admin Panel (disimpan persisten)">
                        <i class="bi bi-shield-lock me-1"></i> Kembali ke Admin Panel
                    </a>
                @endif
            @endif

            <div class="who-pill">
                @php
                    $userFoto = $user && $user->pesertaMagang ? $user->pesertaMagang->foto : null;
                @endphp
                @if($userFoto)
                    <img src="{{ \Illuminate\Support\Str::startsWith($userFoto, 'http') ? $userFoto : asset($userFoto) }}" alt="Avatar" style="width:34px; height:34px; border-radius:50%; object-fit:cover; border:1.5px solid var(--primary);">
                @else
                    <div class="avatar">{{ strtoupper(substr($user->name ?? 'P', 0, 1)) }}</div>
                @endif
                <div>
                    <div class="who-name">{{ $user->name ?? 'Pengguna' }}</div>
                    <div class="who-role">{{ $isAdminView ? 'Administrator' : ($realRole === 'admin' ? 'Peserta (Admin)' : 'Peserta') }}</div>
                </div>
            </div>
        </div>
    </header>

    <main class="page">
        @if (session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div class="alert-box alert-warning">{{ session('warning') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-box alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-box alert-danger">
                <strong><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> Terjadi Kesalahan Pengisian Form:</strong>
                <ul style="margin:4px 0 0 18px; padding:0;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="page-foot">
        © {{ date('Y') }} PT Inovindo Digital &amp; Media
    </footer>
</div>

<script>
    (function () {
        var toggle = document.getElementById('menuToggle');
        var scrim  = document.getElementById('scrim');
        if (!toggle) return;
        function close() { document.body.classList.remove('nav-open'); }
        toggle.addEventListener('click', function () { document.body.classList.toggle('nav-open'); });
        if (scrim) scrim.addEventListener('click', close);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    })();
</script>

@include('partials.driver-tour')
    @stack('scripts')
</body>
</html>
