<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PerformaController;
use App\Http\Controllers\BriefingController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MahasiswaProfileController;

/*
|--------------------------------------------------------------------------
| HOME & AUTH REDIRECT & ROLE SWITCHER
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return redirect()->route('mahasiswa.dashboard');
        }
        $activeRole = session('active_role', 'admin');
        return ($activeRole === 'peserta' || $activeRole === 'mahasiswa')
            ? redirect()->route('mahasiswa.dashboard')
            : redirect()->route('admin.dashboard');
    }
    return view('welcome');
});

// Route beralih (switch) role khusus untuk akun Administrator
Route::get('/switch-role/{role}', function (Request $request, $role) {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    // Hanya akun yang role utamanya 'admin' di database yang diizinkan beralih tampilan
    if ($user->role !== 'admin') {
        return redirect()->route('mahasiswa.dashboard')->with('error', 'Hanya akun Administrator yang memiliki akses untuk beralih mode role.');
    }

    if (in_array($role, ['admin', 'peserta', 'mahasiswa'])) {
        $targetRole = ($role === 'mahasiswa') ? 'peserta' : $role;
        session(['active_role' => $targetRole]);

        // Jika pindah ke mode peserta, pastikan data PesertaMagang pengguna terhubung agar tidak error
        if ($targetRole === 'peserta') {
            $peserta = \App\Models\PesertaMagang::where('user_id', $user->id)->first();
            if (!$peserta) {
                \App\Models\PesertaMagang::create([
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'status' => 'aktif',
                    'status_pengajuan' => 'Diterima',
                    'program' => 'Web Development',
                    'institusi' => 'PT Inovindo Media',
                ]);
            }
            return redirect()->route('mahasiswa.dashboard')->with('success', 'Berhasil beralih ke Mode Peserta Magang.');
        }

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil kembali ke Mode Admin Panel.');
    }

    return back()->with('error', 'Pilihan role tidak valid.');
})->name('switch-role');

/*
|--------------------------------------------------------------------------
| LOGIN & REGISTER & LOGOUT
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return redirect()->route('mahasiswa.dashboard');
        }
        $activeRole = session('active_role', 'admin');
        return ($activeRole === 'peserta' || $activeRole === 'mahasiswa')
            ? redirect()->route('mahasiswa.dashboard')
            : redirect()->route('admin.dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
            ->withInput();
    }

    // Bersihkan seluruh session lama untuk mencegah sisa-sisa role dari login sebelumnya
    $request->session()->invalidate();
    Auth::login($user, true);
    $request->session()->regenerate();
    $request->session()->forget('active_role');
    session(['active_role' => $user->role]);

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('mahasiswa.dashboard');
})->name('login.process');

// Route Lupa Sandi & Pemulihan Kata Sandi
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.forgot');

Route::post('/forgot-password', function (Request $request) {
    $request->validate([
        'email' => 'required|email|exists:users,email',
    ], [
        'email.required' => 'Silakan masukkan alamat email terdaftar Anda.',
        'email.email' => 'Format alamat email tidak valid.',
        'email.exists' => 'Alamat email tidak ditemukan dalam sistem Inovindo Academy.',
    ]);

    $user = User::where('email', $request->email)->first();
    return back()->with('found_user', $user)->with('status', 'Email terverifikasi! Silakan buat kata sandi baru Anda.');
})->name('password.forgot.process');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'password' => 'required|min:6|confirmed',
    ], [
        'password.required' => 'Silakan masukkan kata sandi baru.',
        'password.min' => 'Kata sandi minimal 6 karakter.',
        'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
    ]);

    $user = User::where('email', $request->email)->firstOrFail();
    $user->password = Hash::make($request->password);
    $user->save();

    return redirect()->route('login')->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
})->name('password.reset.process');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'role' => 'required|in:mahasiswa,admin',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    if ($user->role === 'mahasiswa') {
        \App\Models\PesertaMagang::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
            'status' => 'non-aktif',
            'status_pengajuan' => 'Belum Lengkap',
        ]);
    }

    Auth::login($user, true);
    $request->session()->regenerate();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard')->with('success', 'Akun admin berhasil dibuat.');
    }

    return redirect()->route('mahasiswa.permintaan')->with('info', 'Akun pendaftaran berhasil dibuat! Silakan unggah berkas pendaftaran magang Anda di bawah ini.');
})->name('register.process');

Route::match(['get', 'post'], '/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
})->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN / MENTOR ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // 1. Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // 2. Manajemen Peserta Magang & ACC Permintaan Magang
    Route::get('/data-peserta', [PesertaController::class, 'dataPeserta'])->name('peserta.data');
    Route::resource('peserta', PesertaController::class)->parameters(['peserta' => 'peserta']);
    Route::post('/peserta/{peserta}/acc', [PesertaController::class, 'accStatus'])->name('peserta.acc');

    // 3. Manajemen Ruangan, Titik Geolocation & Booking
    Route::resource('ruangan', RuanganController::class);
    Route::post('/ruangan/jadwal', [RuanganController::class, 'storeJadwal'])->name('ruangan.jadwal.store');
    Route::delete('/ruangan/jadwal/{jadwal}', [RuanganController::class, 'destroyJadwal'])->name('ruangan.jadwal.destroy');
    Route::post('/ruangan/assign-peserta', [RuanganController::class, 'assignPeserta'])->name('ruangan.assign-peserta');

    // 4. Audit Presensi & Titik Lokasi
    Route::get('/absensi', [AbsensiController::class, 'adminIndex'])->name('absensi.index');
    Route::get('/report/absensi/csv', [ReportController::class, 'attendanceCsv'])->name('report.attendance');

    // 5. Leaderboard Absensi (Proposal Bab 4.3)
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');

    // 6. Tracking Performa & Komparasi Top/Bottom Performer (Proposal Bab 4.1 & 4.4)
    Route::get('/performa', [PerformaController::class, 'index'])->name('performa.index');

    // 7. Briefing Pagi & Sore (Proposal Bab 4.5)
    Route::get('/briefing', [BriefingController::class, 'index'])->name('briefing.index');
    Route::post('/briefing/{briefing}/review', [BriefingController::class, 'review'])->name('briefing.review');
    Route::post('/briefing/agenda', [BriefingController::class, 'storeAgenda'])->name('briefing.agenda');
    // 8. Modul Manajemen Tugas & Penilaian Project
    Route::get('/tugas', [\App\Http\Controllers\TugasController::class, 'adminIndex'])->name('tugas.index');
    Route::post('/tugas', [\App\Http\Controllers\TugasController::class, 'store'])->name('tugas.store');
    Route::post('/tugas/{tugas}/nilai', [\App\Http\Controllers\TugasController::class, 'nilai'])->name('tugas.nilai');
    Route::delete('/tugas/{tugas}', [\App\Http\Controllers\TugasController::class, 'destroy'])->name('tugas.destroy');

    Route::get('/pembayaran', fn () => redirect()->route('admin.dashboard'))->name('pembayaran.index');

    Route::get('/sertifikat', [\App\Http\Controllers\SertifikatController::class, 'adminIndex'])->name('sertifikat.index');
    Route::post('/sertifikat', [\App\Http\Controllers\SertifikatController::class, 'store'])->name('sertifikat.store');
    Route::delete('/sertifikat/{sertifikat}', [\App\Http\Controllers\SertifikatController::class, 'destroy'])->name('sertifikat.destroy');

    // 9. Manajemen Masukan & Feedback Peserta Magang
    Route::get('/feedback', [\App\Http\Controllers\FeedbackController::class, 'adminIndex'])->name('feedback.index');
    Route::post('/feedback/{feedback}/balas', [\App\Http\Controllers\FeedbackController::class, 'adminBalas'])->name('feedback.balas');
    Route::delete('/feedback/{feedback}', [\App\Http\Controllers\FeedbackController::class, 'destroy'])->name('feedback.destroy');

    // 10. Manajemen Tata Tertib Magang
    Route::resource('tata-tertib', \App\Http\Controllers\TataTertibController::class);

    // 11. Pengaturan Jam Kerja, Jam Masuk & Briefing
    Route::get('/pengaturan-jam', [\App\Http\Controllers\PengaturanController::class, 'index'])->name('pengaturan.jam.index');
    Route::put('/pengaturan-jam', [\App\Http\Controllers\PengaturanController::class, 'update'])->name('pengaturan.jam.update');

    // 12. CMS Pengaturan Landing Page & Galeri
    Route::get('/landing-page', [\App\Http\Controllers\LandingPageController::class, 'adminIndex'])->name('landing-page.index');
    Route::put('/landing-page', [\App\Http\Controllers\LandingPageController::class, 'update'])->name('landing-page.update');
    Route::post('/landing-page/galeri', [\App\Http\Controllers\LandingPageController::class, 'storeGalleryPhoto'])->name('landing-page.galeri.store');
    Route::delete('/landing-page/galeri/{id}', [\App\Http\Controllers\LandingPageController::class, 'destroyGalleryPhoto'])->name('landing-page.galeri.destroy');

});

/*
|--------------------------------------------------------------------------
| MAHASISWA / PESERTA MAGANG ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'peserta.acc'])->prefix('peserta-magang')->name('mahasiswa.')->group(function () {

    // 1. Beranda / Dashboard
    Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');

    // 2. Profil Saya
    Route::get('/profil', [MahasiswaProfileController::class, 'index'])->name('profil');
    Route::post('/profil/update', [MahasiswaProfileController::class, 'updateBiodata'])->name('profil.update');
    Route::post('/profil/update-institusi', [MahasiswaProfileController::class, 'updateInstitusi'])->name('profil.updateInstitusi');
    Route::post('/profil/update-foto', [MahasiswaProfileController::class, 'updateFoto'])->name('profil.updateFoto');
    Route::post('/profil/update-password', [MahasiswaProfileController::class, 'updatePassword'])->name('profil.updatePassword');

    // 3. Presensi & Titik Lokasi (Proposal Bab 4.2)
    Route::get('/presensi', [AbsensiController::class, 'index'])->name('presensi');
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/presensi/checkin', [AbsensiController::class, 'checkin'])->name('absensi.checkin');
    Route::post('/presensi/checkout', [AbsensiController::class, 'checkout'])->name('absensi.checkout');

    // 3.5 Manajemen Ruangan & Jadwal Booking untuk Peserta
    Route::get('/ruangan-booking', [RuanganController::class, 'mahasiswaIndex'])->name('ruangan');

    // 4. Leaderboard Absensi (Proposal Bab 4.3)
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');
    Route::get('/papan-peringkat', [LeaderboardController::class, 'index'])->name('leaderboard');

    // 5. Tracking Performa Pribadi (Proposal Bab 4.1)
    Route::get('/performa', [PerformaController::class, 'index'])->name('performa.index');
    Route::get('/kinerja', [PerformaController::class, 'index'])->name('performa');

    // 6. Platform Briefing Pagi & Sore (Proposal Bab 4.5)
    Route::get('/briefing', [BriefingController::class, 'index'])->name('briefing.index');
    Route::get('/briefing-harian', [BriefingController::class, 'index'])->name('briefing');
    Route::post('/briefing/pagi', [BriefingController::class, 'storePagi'])->name('briefing.pagi');
    Route::post('/briefing/sore', [BriefingController::class, 'storeSore'])->name('briefing.sore');

    // 7. Modul Administrasi & Manajemen Tugas
    Route::get('/permintaan-magang', [App\Http\Controllers\PermintaanController::class, 'index'])->name('permintaan');
    Route::post('/permintaan-magang', [App\Http\Controllers\PermintaanController::class, 'store'])->name('permintaan.store');
    
    Route::get('/tugas', [\App\Http\Controllers\TugasController::class, 'mahasiswaIndex'])->name('tugas');
    Route::post('/tugas/buat-mandiri', [\App\Http\Controllers\TugasController::class, 'mahasiswaStore'])->name('tugas.mandiri.store');
    Route::post('/tugas/{tugas}/submit', [\App\Http\Controllers\TugasController::class, 'submit'])->name('tugas.submit');
    Route::post('/tugas/{tugas}/revisi', [\App\Http\Controllers\TugasController::class, 'resubmit'])->name('tugas.resubmit');
    Route::post('/tugas/{tugas}/update', [\App\Http\Controllers\TugasController::class, 'mahasiswaUpdate'])->name('tugas.update');
    Route::delete('/tugas/{tugas}', [\App\Http\Controllers\TugasController::class, 'mahasiswaDestroy'])->name('tugas.destroy');
    
    Route::get('/sertifikat', [\App\Http\Controllers\SertifikatController::class, 'mahasiswaIndex'])->name('sertifikat');
    
    Route::get('/pembayaran', fn () => redirect()->route('mahasiswa.dashboard'))->name('pembayaran');
    
    // Tata Tertib & Evaluasi & Feedback Peserta
    Route::get('/tata-tertib', [\App\Http\Controllers\TataTertibController::class, 'mahasiswaIndex'])->name('tata-tertib');
    Route::get('/penilaian', [\App\Http\Controllers\EvaluasiController::class, 'penilaian'])->name('penilaian');
    Route::get('/evaluasi', [\App\Http\Controllers\EvaluasiController::class, 'index'])->name('evaluasi');
    Route::get('/feedback', [\App\Http\Controllers\FeedbackController::class, 'mahasiswaIndex'])->name('feedback');
    Route::post('/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedback.store');

});

// Redirect alias /permintaan-magang to /peserta-magang/permintaan-magang
Route::get('/permintaan-magang', function () {
    if (!Auth::check()) {
        return redirect()->route('login')->with('info', 'Silakan masuk atau daftar akun terlebih dahulu untuk mengakses pengajuan berkas magang.');
    }
    return redirect()->route('mahasiswa.permintaan');
});

// Redirect legacy /mahasiswa routes to /peserta-magang
Route::get('/mahasiswa/{path?}', function ($path = null) {
    return redirect('/peserta-magang' . ($path ? '/' . $path : '/dashboard'));
})->where('path', '.*');