@extends('layouts.app')

@section('title', 'Tata Tertib Peserta Magang')
@section('subtitle', 'Ketentuan, aturan disiplin, dan pedoman etika di PT Inovindo Digital & Media')

@push('styles')
<style>
    .rules-hero {
        background: linear-gradient(135deg, #0F766E 0%, #115E59 50%, #064E3B 100%);
        border-radius: 16px;
        padding: 32px 28px;
        color: #ffffff;
        margin-bottom: 28px;
        box-shadow: 0 10px 25px -5px rgba(15, 118, 110, 0.3);
        position: relative;
        overflow: hidden;
    }

    .rules-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(8px);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 14px;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .hero-title {
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .hero-desc {
        font-size: 14px;
        opacity: 0.95;
        line-height: 1.6;
        max-width: 850px;
    }

    .rules-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }

    .rule-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .rule-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 20px -6px rgba(0,0,0,0.08);
        border-color: #0F766E;
    }

    .rule-card-num {
        position: absolute;
        top: 18px;
        right: 18px;
        font-size: 12px;
        font-weight: 800;
        color: #94A3B8;
        background: #F8FAFC;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #E2E8F0;
    }

    .rule-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .rule-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #CCFBF1;
        color: #0F766E;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .rule-title {
        font-size: 15.5px;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.3;
    }

    .rule-list {
        list-style: none;
        padding: 0;
        margin: 0;
        font-size: 13px;
        color: #475569;
        line-height: 1.55;
    }

    .rule-list li {
        position: relative;
        padding-left: 18px;
        margin-bottom: 8px;
    }

    .rule-list li:last-child {
        margin-bottom: 0;
    }

    .rule-list li::before {
        content: '•';
        position: absolute;
        left: 4px;
        top: 0;
        color: #0F766E;
        font-weight: bold;
        font-size: 14px;
    }

    /* CARD VARIANTS */
    .rule-card.danger-card {
        border-color: #FCA5A5;
        background: #FFF5F5;
    }
    .rule-card.danger-card:hover {
        border-color: #EF4444;
    }
    .rule-card.danger-card .rule-icon {
        background: #FEE2E2;
        color: #DC2626;
    }
    .rule-card.danger-card .rule-list li::before {
        color: #DC2626;
    }

    .rule-card.warning-card {
        border-color: #FCD34D;
        background: #FFFBEB;
    }
    .rule-card.warning-card:hover {
        border-color: #F59E0B;
    }
    .rule-card.warning-card .rule-icon {
        background: #FEF3C7;
        color: #D97706;
    }
    .rule-card.warning-card .rule-list li::before {
        color: #D97706;
    }

    /* COMMITMENT CARD */
    .commitment-card {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        border-radius: 16px;
        padding: 28px;
        color: #ffffff;
        text-align: center;
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.25);
    }

    .commitment-quote {
        font-size: 18px;
        font-weight: 800;
        font-style: italic;
        margin-bottom: 8px;
        letter-spacing: 0.3px;
    }

    .commitment-sub {
        font-size: 13.5px;
        opacity: 0.92;
        margin-bottom: 20px;
    }

    .btn-agree {
        background: #ffffff;
        color: #047857;
        font-size: 14px;
        font-weight: 700;
        padding: 12px 28px;
        border-radius: 30px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-agree:hover {
        transform: scale(1.03);
        background: #F0FDF4;
        box-shadow: 0 6px 16px rgba(0,0,0,0.2);
    }

    @media (max-width: 1024px) {
        .rules-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .rules-grid {
            grid-template-columns: 1fr;
        }
        .rules-hero {
            padding: 24px 20px;
        }
        .hero-title {
            font-size: 20px;
        }
    }
</style>
@endpush

@section('content')

<!-- HERO BANNER -->
<div class="rules-hero">
    <div class="hero-badge">
        <span>📜</span> GUIDELINE &amp; CODE OF CONDUCT 2026
    </div>
    <h2 class="hero-title">Tata Tertib Peserta Magang PT Inovindo Digital &amp; Media</h2>
    <p class="hero-desc">
        Selamat datang di lingkungan <strong>PT Inovindo Digital &amp; Media</strong>. Untuk menciptakan lingkungan kerja dan pembelajaran yang nyaman, disiplin, aman, dan profesional, setiap peserta magang diwajibkan memahami serta mematuhi tata tertib yang berlaku di bawah ini.
    </p>
</div>

@php
    $activeRules = isset($rules) && $rules->isNotEmpty() 
        ? $rules 
        : \App\Models\TataTertib::where('is_aktif', true)->orderBy('urutan')->get();
@endphp

<!-- DYNAMIC RULES GRID -->
<div class="rules-grid">
    @forelse ($activeRules as $index => $r)
        @php
            $isDanger = str_contains(strtolower($r->kategori), 'larangan') || str_contains(strtolower($r->judul), 'larangan');
            $isWarning = str_contains(strtolower($r->kategori), 'sanksi') || str_contains(strtolower($r->judul), 'sanksi') || str_contains(strtolower($r->judul), 'pelanggaran');
            $cardClass = $isDanger ? 'danger-card' : ($isWarning ? 'warning-card' : '');
            $numFormatted = str_pad($r->urutan ?? ($index + 1), 2, '0', STR_PAD_LEFT);
        @endphp
        <div class="rule-card {{ $cardClass }}">
            <span class="rule-card-num">#{{ $numFormatted }}</span>
            <div class="rule-header">
                <div class="rule-icon">{{ $r->icon ?? '📋' }}</div>
                <div>
                    <div class="rule-title">{{ $r->judul }}</div>
                    <span style="font-size:11px; color:#64748b; font-weight:600;">{{ $r->kategori }}</span>
                </div>
            </div>
            @if($r->deskripsi)
                <p style="font-size:12px; color:#64748b; margin-bottom:10px; line-height:1.4;">{{ $r->deskripsi }}</p>
            @endif
            <ul class="rule-list">
                @foreach ($r->poin_list as $poin)
                    <li>{{ $poin }}</li>
                @endforeach
            </ul>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; padding: 24px; text-align: center;">
            <p style="color:var(--text-muted); margin:0;">Belum ada tata tertib yang dipublikasikan oleh Administrator.</p>
        </div>
    @endforelse
</div>

<!-- COMMITMENT QUOTE BOX -->
<div class="commitment-card">
    <div style="font-size: 28px; margin-bottom: 6px;">🌱</div>
    <div class="commitment-quote">
        “Disiplin dalam waktu, profesional dalam sikap, bertanggung jawab dalam pekerjaan.”
    </div>
    <p class="commitment-sub">
        Komitmen Peserta Magang PT Inovindo Digital &amp; Media
    </p>
    <button class="btn-agree" onclick="confirmAgreement()">
        <span>✅</span> Saya Memahami &amp; Bersedia Mematuhi Tata Tertib
    </button>
</div>

@push('scripts')
<script>
function confirmAgreement() {
    alert("Terima kasih! Komitmen Anda telah dicatat. Mari bersama-sama membangun lingkungan kerja yang profesional, nyaman, dan produktif di PT Inovindo Digital & Media.");
}
</script>
@endpush

@endsection
