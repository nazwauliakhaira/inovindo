<div class="iv-sidebar">
    <div class="iv-sidebar-logo">
        <img src="{{ asset('images/logo.png') }}" onerror="this.style.display='none'">
        <div>
            <h2>Inovindo Academy</h2>
            <span>Admin Panel</span>
        </div>
    </div>

    <div class="iv-menu-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="iv-menu-item {{ ($active ?? '') == 'dashboard' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-speedometer2"></i></span> Beranda
    </a>

    <div class="iv-menu-label">Kelola Peserta &amp; Berkas</div>
    <a href="{{ route('admin.peserta.index') }}" class="iv-menu-item {{ ($active ?? '') == 'peserta' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-person-check"></i></span> Peserta &amp; Berkas Magang
    </a>
    <a href="{{ route('admin.ruangan.index') }}" class="iv-menu-item {{ ($active ?? '') == 'ruangan' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-building"></i></span> Ruangan &amp; Titik Lokasi
    </a>

    <div class="iv-menu-label">Tracking &amp; Performa</div>
    <a href="{{ route('admin.absensi.index') }}" class="iv-menu-item {{ ($active ?? '') == 'absensi' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-geo-alt"></i></span> Audit Absensi &amp; GPS
    </a>
    <a href="{{ route('admin.leaderboard.index') }}" class="iv-menu-item {{ ($active ?? '') == 'leaderboard' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-trophy"></i></span> Leaderboard Absensi
    </a>
    <a href="{{ route('admin.performa.index') }}" class="iv-menu-item {{ ($active ?? '') == 'performa' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-lightning-charge"></i></span> Performa Peserta
    </a>
    <a href="{{ route('admin.briefing.index') }}" class="iv-menu-item {{ ($active ?? '') == 'briefing' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-megaphone"></i></span> Briefing Pagi/Sore
    </a>

    <div class="iv-menu-label">Administrasi Tambahan</div>
    <a href="{{ route('admin.tugas.index') }}" class="iv-menu-item {{ ($active ?? '') == 'tugas' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-briefcase"></i></span> Manajemen Tugas
    </a>
    <a href="{{ route('admin.tata-tertib.index') }}" class="iv-menu-item {{ ($active ?? '') == 'tata-tertib' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-journal-text"></i></span> Tata Tertib Magang
    </a>
    <a href="{{ route('admin.pengaturan.jam.index') }}" class="iv-menu-item {{ ($active ?? '') == 'jam-kerja' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-clock-history"></i></span> Jam Kerja &amp; Presensi
    </a>
    <a href="{{ route('admin.sertifikat.index') }}" class="iv-menu-item {{ ($active ?? '') == 'sertifikat' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-mortarboard"></i></span> Penerbitan E-Sertifikat
    </a>
    <a href="{{ route('admin.feedback.index') }}" class="iv-menu-item {{ ($active ?? '') == 'feedback' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-chat-left-dots"></i></span> Masukan &amp; Feedback
    </a>
    <a href="{{ route('admin.landing-page.index') }}" class="iv-menu-item {{ ($active ?? '') == 'landing-page' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-palette"></i></span> CMS Landing Page
    </a>

    <div class="iv-menu-label">Akun</div>
    <a href="{{ route('logout') }}" class="iv-menu-item">
        <span class="iv-icon"><i class="bi bi-box-arrow-right"></i></span> Keluar
    </a>
</div>
