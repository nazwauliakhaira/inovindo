<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AbsensiBriefing;
use App\Models\PerformaPeserta;
use App\Models\PesertaMagang;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluasiController extends Controller
{
    /**
     * Tampilkan catatan evaluasi berkala dari pembimbing untuk peserta magang yang sedang login.
     */
    public function index()
    {
        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        $evaluasis = collect();

        if ($peserta) {
            // 1. Catatan Evaluasi dari Performa Peserta (Bulanan/Periodic)
            $performaEvaluasi = PerformaPeserta::where('peserta_magang_id', $peserta->id)
                ->whereNotNull('catatan')
                ->where('catatan', '!=', '')
                ->get()
                ->map(function ($p) {
                    return [
                        'judul' => 'Evaluasi Performa Periode ' . ($p->periode ?? 'Berjalan'),
                        'tanggal' => $p->updated_at ? $p->updated_at->isoFormat('D MMMM Y') : date('d F Y'),
                        'isi' => $p->catatan,
                        'kategori' => $p->kategori ?? 'Evaluasi Bulanan',
                    ];
                });

            // 2. Catatan Evaluasi / Feedback dari Briefing Harian
            $briefingEvaluasi = AbsensiBriefing::where('user_id', $user->id)
                ->where(function ($q) {
                    $q->whereNotNull('catatan_mentor')->where('catatan_mentor', '!=', '')
                      ->orWhereNotNull('nilai_review');
                })
                ->latest('tanggal')
                ->get()
                ->map(function ($b) {
                    $isi = [];
                    if (!empty($b->catatan_mentor)) {
                        $isi[] = $b->catatan_mentor;
                    }
                    if ($b->nilai_review) {
                        $isi[] = "Nilai Review Briefing: " . $b->nilai_review . "/100";
                    }
                    return [
                        'judul' => 'Review Briefing (' . ucfirst($b->jenis) . ')',
                        'tanggal' => $b->tanggal ? $b->tanggal->isoFormat('D MMMM Y') : date('d F Y'),
                        'isi' => implode(' | ', $isi),
                        'kategori' => 'Briefing Harian',
                    ];
                });

            // 3. Catatan Evaluasi / Feedback dari Tugas Proyek
            $tugasEvaluasi = Tugas::where('user_id', $user->id)
                ->where(function ($q) {
                    $q->whereNotNull('catatan_mentor')->where('catatan_mentor', '!=', '')
                      ->orWhereNotNull('catatan_revisi')->where('catatan_revisi', '!=', '');
                })
                ->latest()
                ->get()
                ->map(function ($t) {
                    $isi = [];
                    if (!empty($t->catatan_mentor)) {
                        $isi[] = "Catatan Mentor: " . $t->catatan_mentor;
                    }
                    if (!empty($t->catatan_revisi)) {
                        $isi[] = "Catatan Revisi: " . $t->catatan_revisi;
                    }
                    return [
                        'judul' => 'Evaluasi Tugas: ' . $t->judul_tugas,
                        'tanggal' => $t->updated_at ? $t->updated_at->isoFormat('D MMMM Y') : date('d F Y'),
                        'isi' => implode(' | ', $isi),
                        'kategori' => 'Tugas Proyek',
                    ];
                });

            $evaluasis = $evaluasis->concat($performaEvaluasi)
                ->concat($briefingEvaluasi)
                ->concat($tugasEvaluasi);
        }

        return view('Mahasiswa.evaluasi', compact('evaluasis', 'peserta'));
    }

    /**
     * Tampilkan hasil penilaian indikator kinerja objektif peserta.
     */
    public function penilaian()
    {
        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        $skorKehadiran = 0;
        $skorTugas = 0;
        $skorKomunikasi = 0;
        $skorKetepatan = 0;

        $rincianKehadiran = 'Belum ada data presensi GPS.';
        $rincianTugas = 'Belum ada tugas yang dikumpulkan.';
        $rincianKomunikasi = 'Belum ada review briefing dari mentor.';
        $rincianKetepatan = 'Belum ada rekam jam masuk GPS.';

        if ($peserta) {
            // 1. Kedisiplinan & Presensi
            $absensi = Absensi::where('peserta_magang_id', $peserta->id)->get();
            $totalAbs = $absensi->count();
            if ($totalAbs > 0) {
                $hadirTepat = $absensi->where('status', 'hadir')->count();
                $telat = $absensi->where('status', 'telat')->count();
                $izin = $absensi->whereIn('status', ['sakit', 'izin'])->count();

                $skorKehadiran = round((($hadirTepat * 100) + ($telat * 75) + ($izin * 90)) / $totalAbs);
                $skorKetepatan = round(($hadirTepat / $totalAbs) * 100);

                $rincianKehadiran = "Riwayat dari {$totalAbs} presensi ({$hadirTepat} Hadir Tepat, {$telat} Telat, {$izin} Izin/Sakit).";
                $rincianKetepatan = "{$hadirTepat} dari {$totalAbs} presensi tepat waktu tanpa keterlambatan.";
            }

            // 2. Kualitas Pekerjaan (Tugas)
            $tugas = Tugas::where('user_id', $user->id)->get();
            $totalTugas = $tugas->count();
            $tugasDinilai = $tugas->whereNotNull('nilai');
            if ($tugasDinilai->count() > 0) {
                $skorTugas = round($tugasDinilai->avg('nilai'));
                $rincianTugas = "Rata-rata dari {$tugasDinilai->count()} tugas yang telah dinilai mentor.";
            } elseif ($totalTugas > 0) {
                $skorTugas = 0;
                $rincianTugas = "{$totalTugas} tugas telah dikumpulkan (Menunggu penilaian mentor).";
            }

            // 3. Briefing & Komunikasi
            $briefings = AbsensiBriefing::where('user_id', $user->id)->get();
            $totalBriefings = $briefings->count();
            $briefingReviews = $briefings->whereNotNull('nilai_review');
            if ($briefingReviews->count() > 0) {
                $skorKomunikasi = round($briefingReviews->avg('nilai_review'));
                $rincianKomunikasi = "Rata-rata dari {$briefingReviews->count()} review briefing oleh mentor.";
            } elseif ($totalBriefings > 0) {
                $skorKomunikasi = 0;
                $rincianKomunikasi = "{$totalBriefings} laporan briefing terkirim (Menunggu review & nilai dari mentor).";
            }
        }

        $penilaians = [
            [
                'aspek' => 'Kedisiplinan & Presensi',
                'nilai' => $skorKehadiran,
                'status_label' => $skorKehadiran > 0 ? $skorKehadiran . '%' : '0%',
                'keterangan' => $rincianKehadiran
            ],
            [
                'aspek' => 'Kualitas Pekerjaan (Tugas)',
                'nilai' => $skorTugas,
                'status_label' => ($tugasDinilai->count() > 0) ? $skorTugas . '%' : ($totalTugas > 0 ? 'Menunggu Penilaian' : '0%'),
                'keterangan' => $rincianTugas
            ],
            [
                'aspek' => 'Komunikasi & Briefing',
                'nilai' => $skorKomunikasi,
                'status_label' => ($briefingReviews->count() > 0) ? $skorKomunikasi . '%' : ($totalBriefings > 0 ? 'Menunggu Review' : '0%'),
                'keterangan' => $rincianKomunikasi
            ],
            [
                'aspek' => 'Ketepatan Waktu Jam Masuk',
                'nilai' => $skorKetepatan,
                'status_label' => $skorKetepatan . '%',
                'keterangan' => $rincianKetepatan
            ],
        ];

        return view('Mahasiswa.penilaian', compact('penilaians', 'peserta'));
    }
}
