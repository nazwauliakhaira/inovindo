<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun — Inovindo Academy</title>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        }

        body::before {
            content: '';
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(16, 185, 129, 0.15);
            filter: blur(120px);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .register-wrapper {
            width: 100%;
            max-width: 480px;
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
            width: 56px;
            height: 56px;
            margin: 0 auto 12px;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
        }

        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 6px;
        }

        .brand-header h1 {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .brand-header p {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .row-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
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

        @media (max-width: 480px) {
            .row-grid { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>

<body>

<div class="register-wrapper animate-fade-in-up">
    <div class="glass-auth-card">
        <div class="brand-header">
            <div class="logo-box">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Inovindo" onerror="this.src='{{ asset('images/logo.png') }}'">
            </div>
            <h1>Pendaftaran Akun</h1>
            <p>Buat akun baru di Inovindo Academy</p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="form-group-modern">
                <label for="name" class="form-label-modern">Nama Lengkap</label>
                <input id="name" type="text" name="name" class="form-input-modern" value="{{ old('name') }}" placeholder="Masukkan nama Anda" required autofocus>
            </div>

            <div class="form-group-modern">
                <label for="email" class="form-label-modern">Alamat Email</label>
                <input id="email" type="email" name="email" class="form-input-modern" value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>

            <div class="row-grid">
                <div class="form-group-modern">
                    <label for="password" class="form-label-modern">Kata Sandi</label>
                    <div style="position: relative; width: 100%;">
                        <input id="password" type="password" name="password" class="form-input-modern" style="padding-right: 44px;" placeholder="••••••••" required>
                        <button type="button" onclick="togglePasswordVisibility('password', this)" title="Lihat / Sembunyikan Kata Sandi" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #64748b; padding: 4px; display: flex; align-items: center; justify-content: center; z-index: 5;">
                            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-closed" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                        </button>
                    </div>
                </div>

                <div class="form-group-modern">
                    <label for="password_confirmation" class="form-label-modern">Ulangi Sandi</label>
                    <div style="position: relative; width: 100%;">
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-input-modern" style="padding-right: 44px;" placeholder="••••••••" required>
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" title="Lihat / Sembunyikan Kata Sandi" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #64748b; padding: 4px; display: flex; align-items: center; justify-content: center; z-index: 5;">
                            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-closed" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-group-modern">
                <label for="role" class="form-label-modern">Daftar Sebagai</label>
                <select id="role" name="role" class="form-input-modern" required>
                    <option value="mahasiswa" {{ old('role') === 'mahasiswa' ? 'selected' : '' }}>🎓 Peserta Magang / Mahasiswa</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>🔑 Administrator / Mentor</option>
                </select>
            </div>

            <button class="btn-inovindo btn-primary-gradient" style="width: 100%; padding: 0.85rem; font-size: 1rem; margin-top: 8px;" type="submit">
                Buat Akun Sekarang
            </button>
        </form>
    </div>

    <div class="auth-footer">
        Sudah memiliki akun? <a href="{{ route('login') }}">Masuk ke Portal</a><br>
        <a href="{{ url('/') }}" style="color: rgba(255, 255, 255, 0.6); font-size: 13px; font-weight: 500;">&larr; Kembali ke Halaman Utama</a>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const openIcon = btn.querySelector('.eye-open');
        const closedIcon = btn.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            if (openIcon) openIcon.style.display = 'none';
            if (closedIcon) closedIcon.style.display = 'inline-block';
        } else {
            input.type = 'password';
            if (openIcon) openIcon.style.display = 'inline-block';
            if (closedIcon) closedIcon.style.display = 'none';
        }
    }
</script>

</body>
</html>
