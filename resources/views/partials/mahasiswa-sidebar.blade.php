@php
    $user = auth()->user();
    $peserta = $user ? $user->pesertaMagang : null;
    $isApproved = $peserta && (
        $peserta->status_pengajuan === 'Diterima' ||
        ($peserta->status === 'aktif' && ($peserta->status_pengajuan === null || $peserta->status_pengajuan === 'Diterima'))
    );
@endphp

<div class="iv-sidebar">
    <div class="iv-sidebar-logo">
        <img src="{{ asset('images/logo.png') }}" onerror="this.style.display='none'">
        <div>
            <h2>Inovindo Academy</h2>
            <span>Portal Peserta Magang</span>
        </div>
    </div>

    <div class="iv-menu-label">Menu Utama</div>
    <a href="{{ route('mahasiswa.dashboard') }}" class="iv-menu-item {{ ($active ?? '') == 'dashboard' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-house-door"></i></span> Dashboard @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.profil') }}" class="iv-menu-item {{ ($active ?? '') == 'profil' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-person-circle"></i></span> Profil Saya
    </a>
    <a href="{{ route('mahasiswa.presensi') }}" class="iv-menu-item {{ ($active ?? '') == 'presensi' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-geo-alt"></i></span> Presensi @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.briefing.index') }}" class="iv-menu-item {{ ($active ?? '') == 'briefing' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-megaphone"></i></span> Briefing Harian @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.tugas') }}" class="iv-menu-item {{ ($active ?? '') == 'tugas' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-card-checklist"></i></span> Manajemen Tugas @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.leaderboard.index') }}" class="iv-menu-item {{ ($active ?? '') == 'leaderboard' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-trophy"></i></span> Leaderboard @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.performa.index') }}" class="iv-menu-item {{ ($active ?? '') == 'performa' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-lightning-charge"></i></span> Performa Saya @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.penilaian') }}" class="iv-menu-item {{ ($active ?? '') == 'penilaian' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-bullseye"></i></span> Hasil Penilaian @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.evaluasi') }}" class="iv-menu-item {{ ($active ?? '') == 'evaluasi' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-clipboard-check"></i></span> Evaluasi @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.feedback') }}" class="iv-menu-item {{ ($active ?? '') == 'feedback' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-chat-left-dots"></i></span> Feedback @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>
    <a href="{{ route('mahasiswa.permintaan') }}" class="iv-menu-item {{ ($active ?? '') == 'permintaan' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-file-earmark-text"></i></span> Permintaan Magang @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#f59e0b; font-weight:700;"><i class="bi bi-lightning-fill"></i> Wajib</span>@endif
    </a>
    <a href="{{ route('mahasiswa.sertifikat') }}" class="iv-menu-item {{ ($active ?? '') == 'sertifikat' ? 'active' : '' }}" @if(!$isApproved) style="opacity: 0.65;" title="Terkunci" @endif>
        <span class="iv-icon"><i class="bi bi-mortarboard"></i></span> Sertifikat @if(!$isApproved)<span style="margin-left:auto; font-size:10px; color:#ef4444;"><i class="bi bi-lock-fill"></i></span>@endif
    </a>

    <div class="iv-menu-label">Sistem &amp; Informasi</div>
    <a href="{{ route('mahasiswa.tata-tertib') }}" class="iv-menu-item {{ ($active ?? '') == 'tata-tertib' ? 'active' : '' }}">
        <span class="iv-icon"><i class="bi bi-journal-text"></i></span> Tata Tertib
    </a>
    <a href="{{ route('logout') }}" class="iv-menu-item">
        <span class="iv-icon"><i class="bi bi-box-arrow-right"></i></span> Logout
    </a>
</div>
