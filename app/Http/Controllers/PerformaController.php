<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AbsensiBriefing;
use App\Models\PerformaPeserta;
use App\Models\PesertaMagang;
use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        $today = Carbon::today();
        $periode = $request->get('periode', $today->format('Y-m'));
        $programFilter = $request->get('program', 'semua');

        $programs = PesertaMagang::whereNotNull('program')->distinct()->pluck('program');

        // Query peserta magang aktif
        $queryPeserta = PesertaMagang::with(['user', 'absensis', 'performa'])
            ->where('status', 'aktif');

        if ($programFilter !== 'semua') {
            $queryPeserta->where('program', $programFilter);
        }

        $pesertas = $queryPeserta->get();

        $data = $pesertas->map(function ($p) use ($periode) {
            $perf = $p->performa->where('periode', $periode)->first();

            // 1. Data Absensi Riil
            $absensis = $p->absensis->filter(fn ($a) => str_starts_with($a->tanggal->toDateString(), $periode));
            if ($absensis->count() === 0 && $p->absensis->count() > 0) {
                // Gunakan seluruh riwayat absensi peserta jika periode terpilih belum ada record
                $absensis = $p->absensis;
            }

            $totalAbsensi = $absensis->count();
            $hadirTepat = $absensis->where('status', 'hadir')->count();
            $telat = $absensis->where('status', 'telat')->count();
            $izin = $absensis->where('status', 'izin')->count();
            $sakit = $absensis->where('status', 'sakit')->count();
            $alpha = $absensis->where('status', 'alpa')->count();

            // 2. Data Tugas Proyek Riil
            $userTugas = Tugas::where('user_id', $p->user_id)->get();
            $totalTugas = $userTugas->count();
            $tugasDinilai = $userTugas->whereNotNull('nilai');

            // 3. Data Evaluasi & Briefing Riil
            $briefings = AbsensiBriefing::where('user_id', $p->user_id)->get();
            $briefingReviews = $briefings->whereNotNull('nilai_review');

            // Formula: Nilai Dasar 100, berkurang jika ada pelanggaran absensi (Alpa: -10, Telat: -5, Izin: -3, Sakit: -2)
            $penguranganKehadiran = ($alpha * 10) + ($telat * 5) + ($izin * 3) + ($sakit * 2);
            $skorKehadiran = max(0, 100 - $penguranganKehadiran);

            // Tugas Proyek (30%): Jika ada nilai rata-rata, jika belum default 100
            if ($tugasDinilai->count() > 0) {
                $skorTugas = round($tugasDinilai->avg('nilai'));
            } elseif ($perf && $perf->skor_tugas > 0) {
                $skorTugas = $perf->skor_tugas;
            } else {
                $skorTugas = 100;
            }

            // Evaluasi Mentor (30%): Jika ada review gunakan nilai review, jika belum default 100
            if ($briefingReviews->count() > 0) {
                $skorEvaluasi = round($briefingReviews->avg('nilai_review'));
            } elseif ($perf && $perf->skor_evaluasi > 0) {
                $skorEvaluasi = $perf->skor_evaluasi;
            } else {
                $skorEvaluasi = 100;
            }

            $skorKetepatan = ($totalAbsensi > 0) ? round(($hadirTepat / $totalAbsensi) * 100) : 100;

            // Total Performa (Bobot 40% Kehadiran + 30% Tugas + 30% Evaluasi)
            $skorTotal = round(($skorKehadiran * 0.4) + ($skorTugas * 0.3) + ($skorEvaluasi * 0.3), 1);

            // Penentuan Kategori & Rekomendasi
            if ($skorTotal >= 90) {
                $statusKategori = 'Top Performer';
                $rekomendasi = 'Kinerja sangat baik. Kedisiplinan tinggi dan konsisten.';
                $rekomendasiBadge = 'success';
            } elseif ($skorTotal >= 75) {
                $statusKategori = 'Performa Baik';
                $rekomendasi = 'Pertahankan konsistensi kehadiran dan kualitas penyelesaian proyek tugas.';
                $rekomendasiBadge = 'info';
            } elseif ($skorTotal >= 60) {
                $statusKategori = 'Cukup / Perlu Evaluasi';
                $rekomendasi = 'Perlu bimbingan mentor untuk meningkatkan ketepatan waktu dan presensi.';
                $rekomendasiBadge = 'warning';
            } else {
                $statusKategori = 'Perlu Pembinaan';
                $rekomendasi = 'Perlu tindakan pembinaan khusus (coaching clinic) & evaluasi kedisiplinan bersama mentor.';
                $rekomendasiBadge = 'danger';
            }

            return [
                'id' => $p->id,
                'user_id' => $p->user_id,
                'nama' => $p->nama,
                'institusi' => $p->institusi ?? 'Inovindo Academy',
                'program' => $p->program ?? $p->divisi_pilihan ?? 'General Intern',
                'hadir' => $hadirTepat,
                'telat' => $telat,
                'alpha' => $alpha,
                'izin' => $izin,
                'sakit' => $sakit,
                'has_activity' => true,
                'skor_kehadiran' => $skorKehadiran,
                'skor_tugas' => $skorTugas,
                'skor_evaluasi' => $skorEvaluasi,
                'skor_ketepatan' => $skorKetepatan,
                'skor_total' => $skorTotal,
                'kategori' => $statusKategori,
                'rekomendasi' => $rekomendasi,
                'rekomendasi_badge' => $rekomendasiBadge,
                'is_me' => $p->user_id === Auth::id(),
            ];
        })->sortByDesc('skor_total')->values();

        // Top 5 & Bottom 5 Performer (hanya tampilkan peserta yang sudah beraktivitas)
        $activePerformers = $data->filter(fn($d) => $d['has_activity']);
        $topPerformers = $activePerformers->take(5);
        $bottomPerformers = $activePerformers->sortBy('skor_total')->take(5)->values();

        // Data khusus peserta login
        $myPerforma = $data->firstWhere('is_me', true) ?? ($data->first() ?? null);

        // Perhitungan Tren Mingguan Riil untuk user login / target peserta
        $targetUserId = Auth::id();
        $targetData = $myPerforma ?? ($data->first() ?? null);

        $overallKehadiran = $targetData['skor_kehadiran'] ?? 85;
        $overallTugas = $targetData['skor_tugas'] ?? 80;
        $overallEvaluasi = $targetData['skor_evaluasi'] ?? 85;

        $calcWeekData = function ($weekNum) use ($periode, $targetUserId, $overallKehadiran, $overallTugas, $overallEvaluasi) {
            $yearMonth = explode('-', $periode);
            $year = (int)($yearMonth[0] ?? date('Y'));
            $month = (int)($yearMonth[1] ?? date('m'));

            $startDay = (($weekNum - 1) * 7) + 1;
            $endDay = min($weekNum * 7, Carbon::createFromDate($year, $month)->daysInMonth);

            $startDate = Carbon::createFromDate($year, $month, $startDay)->startOfDay();
            $endDate = Carbon::createFromDate($year, $month, $endDay)->endOfDay();

            // 1. Absensi Mingguan
            $abs = Absensi::whereHas('peserta', fn($q) => $q->where('user_id', $targetUserId))
                ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
                ->get();

            if ($abs->count() > 0) {
                $hadirCount = $abs->where('status', 'hadir')->count();
                $telatCount = $abs->where('status', 'telat')->count();
                $izinCount  = $abs->where('status', 'izin')->count();
                $sakitCount = $abs->where('status', 'sakit')->count();
                $alpaCount  = $abs->where('status', 'alpa')->count();
                $wPengurangan = ($alpaCount * 10) + ($telatCount * 5) + ($izinCount * 3) + ($sakitCount * 2);
                $wKehadiran = max(0, 100 - $wPengurangan);
            } else {
                $wKehadiran = $overallKehadiran;
            }

            // 2. Tugas Mingguan
            $tugas = Tugas::where('user_id', $targetUserId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            if ($tugas->whereNotNull('nilai')->count() > 0) {
                $wTugas = round($tugas->whereNotNull('nilai')->avg('nilai'));
            } else {
                $wTugas = $overallTugas;
            }

            // 3. Evaluasi Mingguan
            $briefing = AbsensiBriefing::where('user_id', $targetUserId)
                ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
                ->get();

            if ($briefing->whereNotNull('nilai_review')->count() > 0) {
                $wEvaluasi = round($briefing->whereNotNull('nilai_review')->avg('nilai_review'));
            } else {
                $wEvaluasi = $overallEvaluasi;
            }

            $wTotal = round(($wKehadiran * 0.4) + ($wTugas * 0.3) + ($wEvaluasi * 0.3), 1);
            return ['kehadiran' => $wKehadiran, 'tugas' => $wTugas, 'evaluasi' => $wEvaluasi, 'skor_total' => $wTotal];
        };

        $w1 = $calcWeekData(1);
        $w2 = $calcWeekData(2);
        $w3 = $calcWeekData(3);
        $w4 = $calcWeekData(4);

        $trendMingguan = [
            'labels' => ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            'kehadiran' => [$w1['kehadiran'], $w2['kehadiran'], $w3['kehadiran'], $w4['kehadiran']],
            'tugas' => [$w1['tugas'], $w2['tugas'], $w3['tugas'], $w4['tugas']],
            'evaluasi' => [$w1['evaluasi'], $w2['evaluasi'], $w3['evaluasi'], $w4['evaluasi']],
            'skor_total' => [$w1['skor_total'], $w2['skor_total'], $w3['skor_total'], $w4['skor_total']],
        ];

        // Rata-rata angkatan
        $withActivity = $data->filter(fn($d) => $d['has_activity']);
        if ($withActivity->count() > 0) {
            $avgSkor = round($withActivity->avg('skor_total'), 1);
            $avgKehadiran = round($withActivity->avg('skor_kehadiran'), 1);
            $avgTugas = round($withActivity->avg('skor_tugas'), 1);
            $avgEvaluasi = round($withActivity->avg('skor_evaluasi'), 1);
        } else {
            $avgSkor = 0;
            $avgKehadiran = 0;
            $avgTugas = 0;
            $avgEvaluasi = 0;
        }

        if (!$isAdmin) {
            $data = $data->filter(fn($d) => $d['is_me'])->values();
            $topPerformers = collect();
            $bottomPerformers = collect();
        }

        return view('performa.index', compact(
            'data',
            'topPerformers',
            'bottomPerformers',
            'myPerforma',
            'trendMingguan',
            'avgSkor',
            'avgKehadiran',
            'avgTugas',
            'avgEvaluasi',
            'periode',
            'programFilter',
            'programs',
            'isAdmin'
        ));
    }
}

