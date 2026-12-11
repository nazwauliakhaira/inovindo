<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — Inovindo Academy</title>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f766e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(16, 185, 129, 0.15);
            filter: blur(100px);
            border-radius: 50%;
            top: -100px;
            left: -100px;
            pointer-events: none;
        }

        .forgot-wrapper {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 10;
        }

        .glass-auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: var(--radius-lg);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.3);
            padding: 40px 36px;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .logo-box {
            width: 60px;
            height: 60px;
            margin: 0 auto 14px;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
        }

        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .brand-header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .brand-header p {
            font-size: 13.5px;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        .alert-error {
            background: var(--danger-light);
            border-left: 4px solid var(--danger);
            color: #991b1b;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: var(--success-light);
            border-left: 4px solid var(--primary);
            color: #065f46;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .auth-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
        }

        .auth-footer a {
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="forgot-wrapper animate-fade-in-up">
    <div class="glass-auth-card">
        <div class="brand-header">
            <div class="logo-box">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Inovindo" onerror="this.src='{{ asset('images/logo.png') }}'">
            </div>
            <h1>Pemulihan Kata Sandi</h1>
            <p>Masukkan alamat email terdaftar Anda untuk memperbarui kata sandi akun Inovindo Academy.</p>
        </div>

        @if (session('status'))
            <div class="alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('found_user'))
            <!-- Form Step 2: Reset Kata Sandi Baru -->
            <form method="POST" action="{{ route('password.reset.process') }}">
                @csrf
                <input type="hidden" name="email" value="{{ session('found_user')->email }}">

                <div style="background:#f0fdf4; border:1px solid #bbf7d0; padding:10px 14px; border-radius:10px; font-size:13px; color:#166534; margin-bottom:18px;">
                    👤 Akun Terverifikasi: <strong>{{ session('found_user')->name }}</strong> ({{ session('found_user')->email }})
                </div>

                <div class="form-group-modern">
                    <label for="password" class="form-label-modern">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" class="form-input-modern" placeholder="Minimal 6 karakter" required autofocus>
                </div>

                <div class="form-group-modern">
                    <label for="password_confirmation" class="form-label-modern">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-input-modern" placeholder="Ulangi kata sandi baru" required>
                </div>

                <button class="btn-inovindo btn-primary-gradient" style="width: 100%; padding: 0.85rem; font-size: 1rem; margin-top: 8px;" type="submit">
                    🔒 Simpan Kata Sandi Baru
                </button>
            </form>
        @else
            <!-- Form Step 1: Cari Email Terdaftar -->
            <form method="POST" action="{{ route('password.forgot.process') }}">
                @csrf

                <div class="form-group-modern">
                    <label for="email" class="form-label-modern">Alamat Email Terdaftar</label>
                    <input id="email" type="email" name="email" class="form-input-modern" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>

                <button class="btn-inovindo btn-primary-gradient" style="width: 100%; padding: 0.85rem; font-size: 1rem; margin-top: 8px;" type="submit">
                    🔍 Verifikasi Email & Lanjutkan
                </button>
            </form>
        @endif
    </div>

    <div class="auth-footer">
        Ingat kata sandi Anda? <a href="{{ route('login') }}">Kembali ke Login</a><br>
        <a href="{{ url('/') }}" style="display:inline-block; margin-top:10px; color:rgba(255,255,255,0.7); font-size:13px;">&larr; Kembali ke Halaman Utama</a>
    </div>
</div>

</body>
</html>
