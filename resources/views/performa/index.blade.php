@extends('layouts.app')

@section('title', $isAdmin ? 'Tracking Performa & Analisis Kinerja' : 'Performa Saya')
@section('subtitle', $isAdmin ? 'Evaluasi berkelanjutan berbasis data indikator kehadiran, tugas, dan supervisi mentor' : 'Pantau capaian performa kerja, presensi, tugas, dan evaluasi mentor pribadi Anda')

@push('styles')
<style>
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .metric-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        padding: 20px 22px;
        box-shadow: var(--shadow);
        position: relative;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }

    .metric-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; height: 3.5px;
    }
    .metric-accent-emerald::before { background: linear-gradient(90deg, #166b51, #10b981); }
    .metric-accent-blue::before    { background: linear-gradient(90deg, #0284c7, #38bdf8); }
    .metric-accent-gold::before    { background: linear-gradient(90deg, #b45309, #f59e0b); }
    .metric-accent-purple::before  { background: linear-gradient(90deg, #7c3aed, #a855f7); }

    .metric-val {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 700;
        line-height: 1;
        margin-top: 8px;
        letter-spacing: -.02em;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 22px;
        margin-bottom: 26px;
    }

    .performer-card {
        padding: 14px 16px;
        border-radius: var(--radius);
        border: 1px solid var(--line);
        margin-bottom: 12px;
        background: #fff;
        transition: all .2s ease;
    }
    .performer-card:hover {
        transform: translateX(4px);
        box-shadow: var(--shadow-sm);
    }

    .comp-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    @media (max-width: 1000px) {
        .metric-grid { grid-template-columns: repeat(2, 1fr); }
        .charts-grid { grid-template-columns: 1fr; }
        .comp-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
        .metric-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<!-- Filter Bar -->
<div class="card" style="margin-bottom:24px; padding:16px 22px;">
    <form method="GET" action="{{ url()->current() }}" style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:14px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <label style="font-size:13px; font-weight:600; color:var(--muted);">Periode Evaluasi:</label>
            <input type="month" name="periode" value="{{ $periode }}" class="iv-input" style="width:auto; padding:7px 12px;" onchange="this.form.submit()">
        </div>

        @if ($isAdmin)
            <div style="display:flex; align-items:center; gap:10px;">
                <label style="font-size:13px; font-weight:600; color:var(--muted);">Divisi Magang:</label>
                <select name="program" class="iv-input" style="width:auto; padding:7px 12px;" onchange="this.form.submit()">
                    <option value="semua" {{ $programFilter === 'semua' ? 'selected' : '' }}>Semua Divisi</option>
                    @foreach ($programs as $prog)
                        <option value="{{ $prog }}" {{ $programFilter === $prog ? 'selected' : '' }}>{{ $prog }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <div style="display:flex; align-items:center; gap:8px;">
                <span class="iv-badge iv-badge-green" style="font-size:12px;">🔒 Akses Privat (Performa Pribadi)</span>
            </div>
        @endif
    </form>
</div>

<!-- 4 Metrik Indikator Terukur (Proposal Bab 4.1) -->
<div class="metric-grid">
    <div class="metric-card metric-accent-emerald">
        <span style="font-size:12.5px; color:var(--muted); font-weight:600;">
            {{ $isAdmin ? 'Skor Rata-rata Angkatan' : 'Skor Total Performa Saya' }}
        </span>
        <div class="metric-val" style="color:var(--jade);">
            {{ $isAdmin ? $avgSkor : ($myPerforma['skor_total'] ?? 0) }}%
        </div>
        <div class="iv-progress" style="margin-top:12px;">
            <span style="width:{{ $isAdmin ? $avgSkor : ($myPerforma['skor_total'] ?? 0) }}%"></span>
        </div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px;">
            {{ $isAdmin ? 'Target kelulusan: ≥ 75%' : 'Kategori: ' . ($myPerforma['kategori'] ?? 'Aktif') }}
        </div>
    </div>

    <div class="metric-card metric-accent-blue">
        <span style="font-size:12.5px; color:var(--muted); font-weight:600;">
            {{ $isAdmin ? 'Tingkat Kehadiran Angkatan (40%)' : 'Presensi & Kehadiran (40%)' }}
        </span>
        <div class="metric-val" style="color:#0284c7;">
            {{ $isAdmin ? $avgKehadiran : ($myPerforma['skor_kehadiran'] ?? 0) }}%
        </div>
        <div class="iv-progress" style="margin-top:12px;">
            <span style="width:{{ $isAdmin ? $avgKehadiran : ($myPerforma['skor_kehadiran'] ?? 0) }}%; background:#0284c7;"></span>
        </div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px;">Bobot terbesar performa</div>
    </div>

    <div class="metric-card metric-accent-gold">
        <span style="font-size:12.5px; color:var(--muted); font-weight:600;">
            {{ $isAdmin ? 'Penyelesaian Tugas Angkatan (30%)' : 'Penyelesaian Tugas (30%)' }}
        </span>
        <div class="metric-val" style="color:var(--gold);">
            {{ $isAdmin ? $avgTugas : ($myPerforma['skor_tugas'] ?? 0) }}%
        </div>
        <div class="iv-progress" style="margin-top:12px;">
            <span style="width:{{ $isAdmin ? $avgTugas : ($myPerforma['skor_tugas'] ?? 0) }}%; background:var(--gold);"></span>
        </div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px;">Kualitas &amp; ketepatan deadline</div>
    </div>

    <div class="metric-card metric-accent-purple">
        <span style="font-size:12.5px; color:var(--muted); font-weight:600;">
            {{ $isAdmin ? 'Evaluasi Mentor Angkatan (30%)' : 'Evaluasi Mentor (30%)' }}
        </span>
        <div class="metric-val" style="color:#7c3aed;">
            {{ $isAdmin ? $avgEvaluasi : ($myPerforma['skor_evaluasi'] ?? 0) }}%
        </div>
        <div class="iv-progress" style="margin-top:12px;">
            <span style="width:{{ $isAdmin ? $avgEvaluasi : ($myPerforma['skor_evaluasi'] ?? 0) }}%; background:#7c3aed;"></span>
        </div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:6px;">Inisiatif &amp; supervisi mentor</div>
    </div>
</div>

<!-- Tampilan Grafik Tren Mingguan & Rincian Indikator (Proposal Bab 4.1) -->
<div class="charts-grid">
    <!-- Grafik Tren Mingguan -->
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Grafik Tren Performa Mingguan</h2>
                <p class="lead" style="font-size:12.5px; margin-top:2px;">Pergerakan skor performa selama 4 minggu pada periode berjalan.</p>
            </div>
            <span class="tag">Line Chart</span>
        </div>
        <div style="height:270px; position:relative;">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    <!-- Grafik Distribusi Komponen Penilaian -->
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Bobot Komponen Penilaian</h2>
                <p class="lead" style="font-size:12.5px; margin-top:2px;">Formula penilaian komprehensif objektif.</p>
            </div>
            <span class="tag gold">Formula Bab 4.1</span>
        </div>
        <div style="height:200px; position:relative; margin-bottom:12px;">
            <canvas id="doughnutChart"></canvas>
        </div>
        <div style="font-size:12px; color:var(--muted); line-height:1.6; padding-top:8px; border-top:1px solid var(--line);">
            • <strong>Presensi &amp; Kedisiplinan (40%):</strong> Nilai dasar 100%, berkurang jika ada pelanggaran (Alpa: -10, Telat: -5, Izin: -3, Sakit: -2).<br>
            • <strong>Tugas &amp; Proyek (30%):</strong> Kualitas &amp; ketepatan deadline penugasan (Nilai dasar: 100%).<br>
            • <strong>Evaluasi Mentor (30%):</strong> Penilaian supervisi mentor &amp; keaktifan briefing (Nilai dasar: 100%).
        </div>
    </div>
</div>

<!-- MODUL 4.4: Komparasi Performer & Catatan Pembinaan -->
<div style="margin-bottom:26px;">
    @if ($isAdmin)
        <!-- TAMPILAN ADMIN: TOP 5 & BOTTOM 5 (Supervisi Internal Admin/Mentor) -->
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <div>
                <h2 style="font-size:19px;">Komparasi Performer: Top 5 & Perlu Pembinaan</h2>
                <p class="lead" style="font-size:12.5px; margin-top:2px;">Membantu mentor & manajemen memberikan apresiasi sertifikasi maupun pembinaan terarah.</p>
            </div>
            <span class="tag gold">Supervisi Admin</span>
        </div>

        <div class="comp-grid">
            <!-- TOP 5 PERFORMER -->
            <div class="card" style="border-top:4px solid var(--jade);">
                <div class="card-head">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span style="font-size:20px;">🏆</span>
                        <h3 style="font-size:16px; color:var(--jade);">Top 5 Performer (Capaian Tertinggi)</h3>
                    </div>
                    <span class="iv-badge iv-badge-green">Kandidat Unggul</span>
                </div>

                @forelse ($topPerformers as $idx => $tp)
                    <div class="performer-card" style="background:#f9fdfa; border-color:#d1fae5;">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:6px;">
                            <div>
                                <span style="font-family:'Outfit',sans-serif; font-weight:700; color:var(--jade);">#{{ $idx + 1 }}</span>
                                <strong style="margin-left:4px;">{{ $tp['nama'] }}</strong>
                                <div style="font-size:11.5px; color:var(--muted); margin-top:2px;">{{ $tp['program'] }} · {{ $tp['institusi'] }}</div>
                            </div>
                            <div style="text-align:right;">
                                <span style="font-family:'Outfit',sans-serif; font-size:22px; color:var(--jade); font-weight:700;">
                                    {{ $tp['skor_total'] }}%
                                </span>
                            </div>
                        </div>

                        <div class="iv-progress" style="margin-bottom:8px;">
                            <span style="width:{{ $tp['skor_total'] }}%"></span>
                        </div>

                        <div style="font-size:11.5px; color:#15803d; background:#ecfdf5; padding:5px 10px; border-radius:6px;">
                            💡 <strong>Tindak Lanjut:</strong> {{ $tp['rekomendasi'] }}
                        </div>
                    </div>
                @empty
                    <p style="color:var(--muted); font-size:13px; padding:12px;">Belum ada data performer.</p>
                @endforelse
            </div>

            <!-- BOTTOM 5 PERFORMER (HANYA BISA DILIHAT ADMIN & MENTOR) -->
            <div class="card" style="border-top:4px solid var(--danger);">
                <div class="card-head">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span style="font-size:20px;">⚠️</span>
                        <h3 style="font-size:16px; color:var(--danger);">Perlu Pembinaan (Bottom 5 Performer)</h3>
                    </div>
                    <span class="iv-badge iv-badge-danger">Kerahasiaan Mentor</span>
                </div>

                @forelse ($bottomPerformers as $idx => $bp)
                    <div class="performer-card" style="background:#fffafa; border-color:#fee2e2;">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:6px;">
                            <div>
                                <span style="font-family:'Outfit',sans-serif; font-weight:700; color:var(--danger);">#{{ $idx + 1 }}</span>
                                <strong style="margin-left:4px;">{{ $bp['nama'] }}</strong>
                                <div style="font-size:11.5px; color:var(--muted); margin-top:2px;">{{ $bp['program'] }} · {{ $bp['institusi'] }}</div>
                            </div>
                            <div style="text-align:right;">
                                <span style="font-family:'Outfit',sans-serif; font-size:22px; color:var(--danger); font-weight:700;">
                                    {{ $bp['skor_total'] }}%
                                </span>
                            </div>
                        </div>

                        <div class="iv-progress" style="margin-bottom:8px;">
                            <span style="width:{{ $bp['skor_total'] }}%; background:linear-gradient(90deg, #f59e0b, #ef4444);"></span>
                        </div>

                        <div style="font-size:11.5px; color:#b91c1c; background:#fef2f2; padding:5px 10px; border-radius:6px;">
                            📌 <strong>Supervisi Mentor:</strong> {{ $bp['rekomendasi'] }}
                        </div>
                    </div>
                @empty
                    <p style="color:var(--muted); font-size:13px; padding:12px;">Belum ada data performer.</p>
                @endforelse
            </div>
        </div>
    @else
        <!-- TAMPILAN MAHASISWA: BANNER PRIBADI MENU LEADERBOARD -->
        <div class="card" style="border-top:4px solid var(--jade); padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
            <div>
                <h3 style="font-size: 16px; color: var(--jade); margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                    <span>🏆</span> Papan Peringkat Kedisiplinan Terbuka di Leaderboard
                </h3>
                <p style="font-size: 13px; color: var(--muted); margin: 0;">
                    Rincian performa ini bersifat rahasia dan hanya dapat diakses oleh Anda. Untuk melihat peringkat kedisiplinan dan absensi seluruh peserta magang, silakan kunjungi menu Leaderboard.
                </p>
            </div>
            <a href="{{ route('mahasiswa.leaderboard') }}" class="btn btn-sm btn-primary" style="padding: 9px 20px; border-radius: 8px; font-weight: 700; text-decoration: none;">
                Buka Leaderboard ↗
            </a>
        </div>
    @endif
</div>

<!-- TABEL LENGKAP EVALUASI -->
<div class="card">
    <div class="card-head">
        <div>
            <h2>{{ $isAdmin ? 'Rekapitulasi Performa Seluruh Peserta Magang' : 'Rekapitulasi Performa Saya' }}</h2>
            <p class="lead" style="font-size:12.5px; margin-top:2px;">
                {{ $isAdmin ? 'Matriks penilaian transparan untuk pelaporan manajemen dan sertifikat.' : 'Rincian capaian performa dan indikator penilaian pribadi Anda.' }}
            </p>
        </div>
        <span class="tag">{{ $isAdmin ? $data->count() . ' Peserta' : 'Privat' }}</span>
    </div>

    @if ($data->isEmpty())
        <div class="empty">
            <strong>Belum Ada Data Pada Periode Ini</strong>
            Data performa akan terkalkulasi saat presensi dan penilaian diinput.
        </div>
    @else
        <div class="iv-table-wrap">
            <table class="iv-table">
                <thead>
                    <tr>
                        <th>Peserta Magang</th>
                        <th>Divisi Program</th>
                        <th style="text-align:center;">Kehadiran (40%)</th>
                        <th style="text-align:center;">Tugas (30%)</th>
                        <th style="text-align:center;">Evaluasi (30%)</th>
                        <th style="text-align:center;">Skor Akhir</th>
                        <th>Status & Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $p)
                        <tr class="{{ $p['is_me'] ? 'iv-me' : '' }}">
                            <td>
                                <strong>{{ $p['nama'] }}</strong>
                                @if ($p['is_me']) <span class="iv-badge iv-badge-green" style="font-size:10px; margin-left:4px;">Anda</span> @endif
                                <div style="font-size:11.5px; color:var(--muted);">{{ $p['institusi'] }}</div>
                            </td>
                            <td>{{ $p['program'] ?? '-' }}</td>
                            <td style="text-align:center;">
                                <span class="iv-badge iv-badge-green">{{ $p['skor_kehadiran'] }}%</span>
                            </td>
                            <td style="text-align:center;">
                                <span class="iv-badge iv-badge-warn">{{ $p['skor_tugas'] }}%</span>
                            </td>
                            <td style="text-align:center;">
                                <span class="iv-badge iv-badge-blue">{{ $p['skor_evaluasi'] }}%</span>
                            </td>
                            <td style="text-align:center;">
                                <span style="font-family:'Outfit',sans-serif; font-size:18px; font-weight:700; color:var(--ink);">
                                    {{ $p['skor_total'] }}%
                                </span>
                            </td>
                            <td>
                                <span class="iv-badge {{ $p['skor_total'] >= 85 ? 'iv-badge-green' : ($p['skor_total'] >= 70 ? 'iv-badge-blue' : 'iv-badge-danger') }}">
                                    {{ $p['kategori'] }}
                                </span>
                                <div style="font-size:11px; color:var(--muted); margin-top:2px;">{{ $p['rekomendasi'] }}</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Line Chart Tren Mingguan
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: {!! json_encode($trendMingguan['labels']) !!},
                datasets: [
                    {
                        label: 'Skor Total (%)',
                        data: {!! json_encode($trendMingguan['skor_total']) !!},
                        borderColor: '#166b51',
                        backgroundColor: 'rgba(22,107,81,0.08)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#166b51',
                        pointRadius: 4,
                    },
                    {
                        label: 'Tingkat Kehadiran (%)',
                        data: {!! json_encode($trendMingguan['kehadiran']) !!},
                        borderColor: '#0284c7',
                        borderDash: [4, 4],
                        borderWidth: 2,
                        fill: false,
                        tension: 0.35,
                        pointBackgroundColor: '#0284c7',
                        pointRadius: 3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 20 }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { font: { family: 'Plus Jakarta Sans', size: 12 } }
                    }
                }
            }
        });

        // Doughnut Chart Komponen
        const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ['Presensi (40%)', 'Tugas Proyek (30%)', 'Evaluasi Mentor (30%)'],
                datasets: [{
                    data: [40, 30, 30],
                    backgroundColor: ['#166b51', '#d97706', '#7c3aed'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { family: 'Plus Jakarta Sans', size: 11 } }
                    }
                }
            }
        });
    });
</script>
@endpush
