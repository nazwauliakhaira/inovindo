<?php

namespace App\Http\Controllers;

use App\Models\PesertaMagang;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $filterPeriode = $request->get('periode', 'bulan_ini');
        $filterProgram = $request->get('program', 'semua');

        $today = Carbon::today();
        $labelPeriode = 'Bulan Ini (' . $today->translatedFormat('F Y') . ')';

        $queryPeserta = PesertaMagang::with('user')->where('status', 'aktif');

        if ($filterProgram !== 'semua') {
            $queryPeserta->where('program', $filterProgram);
        }

        $pesertas = $queryPeserta->get();

        // Ambil daftar program unik untuk dropdown filter
        $programs = PesertaMagang::whereNotNull('program')->distinct()->pluck('program');

        $ranking = $pesertas->map(function ($p) use ($filterPeriode, $today) {
            $absensiQuery = Absensi::where('peserta_magang_id', $p->id);

            if ($filterPeriode === 'minggu_ini') {
                $absensiQuery->whereBetween('tanggal', [$today->copy()->startOfWeek(), $today->copy()->endOfWeek()]);
            } elseif ($filterPeriode === 'bulan_ini') {
                $absensiQuery->where('tanggal', 'like', $today->format('Y-m') . '%');
            }
            // 'semua' -> no date filter

            $absensis = $absensiQuery->get();
            $hadirCount = $absensis->where('status', 'hadir')->count();
            $telatCount = $absensis->where('status', 'telat')->count();
            $sakitIzinCount = $absensis->whereIn('status', ['sakit', 'izin'])->count();
            $alpaCount = $absensis->where('status', 'alpa')->count();

            $totalHadir = $hadirCount + $telatCount + $sakitIzinCount;
            $tepatWaktu = $hadirCount;
            $telat = $telatCount;

            // Poin Kedisiplinan: Tepat Waktu = +15 poin, Terlambat & Sakit/Izin =  poin
            $poin = ($tepatWaktu * 15) + ($telat * 5) + ($sakitIzinCount * 5) - ($alpaCount * 10);
            if ($poin < 0) $poin = 0;

            $totalRecorded = $absensis->count();
            $persentaseKehadiran = $totalRecorded > 0 ? round(($totalHadir / $totalRecorded) * 100) : 0;

            return [
                'id' => $p->id,
                'user_id' => $p->user_id,
                'nama' => $p->nama,
                'institusi' => $p->institusi,
                'program' => $p->program,
                'foto' => $p->foto,
                'hadir' => $totalHadir,
                'tepat_waktu' => $tepatWaktu,
                'telat' => $telat,
                'alpa' => $alpaCount,
                'persentase' => $persentaseKehadiran,
                'poin' => $poin,
                'is_me' => $p->user_id === Auth::id(),
            ];
        })
        ->sortByDesc('poin')
        ->values();

        // Tambahkan peringkat nomor urut
        $ranking = $ranking->map(function ($item, $key) {
            $item['rank'] = $key + 1;
            return $item;
        });

        $top3 = $ranking->take(3);
        $myRankData = $ranking->firstWhere('is_me', true);

        return view('Leaderboard.Index', compact(
            'ranking',
            'top3',
            'myRankData',
            'filterPeriode',
            'filterProgram',
            'programs',
            'labelPeriode'
        ));
    }
}
