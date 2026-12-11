<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AbsensiBriefing;
use App\Models\Briefing;
use App\Models\JadwalRuangan;
use App\Models\PerformaPeserta;
use App\Models\PesertaMagang;
use App\Models\Ruangan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $today = Carbon::today();
        $periode = $today->format('Y-m');

        $totalPeserta = PesertaMagang::count();
        $aktifPeserta = PesertaMagang::where('status', 'aktif')->count();
        $totalRuangan = Ruangan::count();

        // Absensi hari ini
        $absensiHariIni = Absensi::with(['peserta.user', 'ruangan'])
            ->whereDate('tanggal', $today)
            ->latest('jam_masuk')
            ->get();

        $hadirHariIni = $absensiHariIni->where('status', 'hadir')->count();

        // Rata-rata performa bulan ini
        $performas = PerformaPeserta::where('periode', $periode)->get();
        $rataRataPerforma = $performas->count() > 0 ? round($performas->avg('skor_total'), 1) : 0;

        // Top 3 performer
        $topPerformers = PerformaPeserta::with('peserta')
            ->where('periode', $periode)
            ->orderByDesc('skor_total')
            ->take(3)
            ->get();

        // Briefing hari ini
        $briefingHariIni = AbsensiBriefing::whereDate('tanggal', $today)->count();

        // Agenda & Booking mendatang
        $jadwalMendatang = JadwalRuangan::with('ruangan')
            ->whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->take(4)
            ->get();

        return view('Admin.dashboard', compact(
            'totalPeserta',
            'aktifPeserta',
            'totalRuangan',
            'hadirHariIni',
            'absensiHariIni',
            'rataRataPerforma',
            'topPerformers',
            'briefingHariIni',
            'jadwalMendatang'
        ));
    }

    public function mahasiswa()
    {
        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->first();
        $today = Carbon::today();
        $periode = $today->format('Y-m');

        if (!$peserta) {
            $peserta = PesertaMagang::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'status' => 'aktif',
                'program' => 'Web Development',
            ]);
        }

        // Status absensi hari ini
        $absensiHariIni = Absensi::with('ruangan')
            ->where('peserta_magang_id', $peserta->id)
            ->whereDate('tanggal', $today)
            ->first();

        $absensiBulanIni = Absensi::where('peserta_magang_id', $peserta->id)
            ->where('tanggal', 'like', $periode . '%')
            ->where('status', 'hadir')
            ->count();

        // Performa & Ranking (Nilai awal 100, berkurang jika ada pelanggaran absensi)
        $performa = PerformaPeserta::where('peserta_magang_id', $peserta->id)
            ->where('periode', $periode)
            ->first();

        $absensisBulan = Absensi::where('peserta_magang_id', $peserta->id)
            ->where('tanggal', 'like', $periode . '%')
            ->get();

        $alpaCount = $absensisBulan->where('status', 'alpa')->count();
        $telatCount = $absensisBulan->where('status', 'telat')->count();
        $izinCount = $absensisBulan->where('status', 'izin')->count();
        $sakitCount = $absensisBulan->where('status', 'sakit')->count();

        $penguranganKehadiran = ($alpaCount * 10) + ($telatCount * 5) + ($izinCount * 3) + ($sakitCount * 2);
        $liveSkorKehadiran = max(0, 100 - $penguranganKehadiran);

        $userTugas = \App\Models\Tugas::where('user_id', $user->id)->get();
        $tugasDinilai = $userTugas->whereNotNull('nilai');
        $liveSkorTugas = ($tugasDinilai->count() > 0) ? round($tugasDinilai->avg('nilai')) : ($performa->skor_tugas ?? 100);

        $briefings = AbsensiBriefing::where('user_id', $user->id)->get();
        $briefingReviews = $briefings->whereNotNull('nilai_review');
        $liveSkorEvaluasi = ($briefingReviews->count() > 0) ? round($briefingReviews->avg('nilai_review')) : ($performa->skor_evaluasi ?? 100);

        $liveSkorTotal = round(($liveSkorKehadiran * 0.4) + ($liveSkorTugas * 0.3) + ($liveSkorEvaluasi * 0.3), 1);

        if (!$performa) {
            $performa = (object)[
                'skor_total' => $liveSkorTotal,
                'skor_kehadiran' => $liveSkorKehadiran,
                'skor_tugas' => $liveSkorTugas,
                'skor_evaluasi' => $liveSkorEvaluasi,
                'kategori' => ($liveSkorTotal >= 90 ? 'Top Performer' : ($liveSkorTotal >= 75 ? 'Performa Baik' : ($liveSkorTotal >= 60 ? 'Cukup / Perlu Evaluasi' : 'Perlu Pembinaan'))),
            ];
        } else {
            $performa->skor_kehadiran = $liveSkorKehadiran;
            $performa->skor_tugas = $liveSkorTugas;
            $performa->skor_evaluasi = $liveSkorEvaluasi;
            $performa->skor_total = $liveSkorTotal;
        }

        $rankingSemua = PerformaPeserta::where('periode', $periode)
            ->orderByDesc('skor_total')
            ->pluck('peserta_magang_id')
            ->toArray();

        $myRank = array_search($peserta->id, $rankingSemua);
        $myRank = ($myRank !== false) ? $myRank + 1 : 1;

        // Briefing hari ini
        $briefingPagi = AbsensiBriefing::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('jenis', 'pagi')
            ->first();

        $briefingSore = AbsensiBriefing::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('jenis', 'sore')
            ->first();

        // Agenda bersama hari ini / mendatang
        $agendaBersama = Briefing::with('ruangan')
            ->whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        // Penempatan Ruangan Peserta & Jadwal Booking Ruangan
        $ruanganSaya = $peserta->ruangan_id ? Ruangan::find($peserta->ruangan_id) : null;

        $temanSeruangan = $ruanganSaya
            ? PesertaMagang::where('ruangan_id', $ruanganSaya->id)
                ->where('id', '!=', $peserta->id)
                ->with('user')
                ->get()
            : collect();

        $semuaRuangan = Ruangan::with(['pesertaMagangs.user'])
            ->withCount('pesertaMagangs')
            ->orderBy('nama_ruangan')
            ->get();

        $jadwalBooking = JadwalRuangan::with(['ruangan', 'user'])
            ->whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $bookingHariIniSaya = ($ruanganSaya && $jadwalBooking->count() > 0)
            ? $jadwalBooking->filter(function($j) use ($ruanganSaya) {
                return $j->ruangan_id == $ruanganSaya->id && Carbon::parse($j->tanggal)->isToday();
            })
            : collect();

        return view('Mahasiswa.dashboard', compact(
            'peserta',
            'absensiHariIni',
            'absensiBulanIni',
            'performa',
            'myRank',
            'briefingPagi',
            'briefingSore',
            'agendaBersama',
            'ruanganSaya',
            'temanSeruangan',
            'semuaRuangan',
            'jadwalBooking',
            'bookingHariIniSaya'
        ));
    }
}
