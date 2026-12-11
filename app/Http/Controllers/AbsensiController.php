<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\PesertaMagang;
use App\Models\Ruangan;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    /**
     * Tampilan Presensi untuk Mahasiswa / Peserta Magang
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        if (!$peserta) {
            $peserta = PesertaMagang::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'status' => 'aktif',
            ]);
        }

        $now = Carbon::now('Asia/Jakarta');
        $today = $now->copy()->startOfDay();

        $selectedBulan = $request->input('bulan', $now->format('m'));
        $selectedTahun = $request->input('tahun', $now->format('Y'));

        $isHariMinggu = $now->isSunday();

        $hariIni = Absensi::with('ruangan')
            ->where('peserta_magang_id', $peserta->id)
            ->whereDate('tanggal', $today)
            ->first();

        // Query statistik presensi peserta berdasarkan bulan & tahun terpilih
        $statsQuery = Absensi::where('peserta_magang_id', $peserta->id);
        if ($selectedBulan !== 'all' && !empty($selectedBulan)) {
            $statsQuery->whereYear('tanggal', $selectedTahun)
                       ->whereMonth('tanggal', (int)$selectedBulan);
        }
        $presensiBulan = $statsQuery->get();

        $hadirBulanIni = $presensiBulan->where('status', 'hadir')->count();
        $telatBulanIni = $presensiBulan->where('status', 'telat')->count(); // Hitungan otomatis telat untuk peserta
        $sakitBulanIni = $presensiBulan->where('status', 'sakit')->count();
        $izinBulanIni  = $presensiBulan->where('status', 'izin')->count();
        $totalPresensiBulanIni = $presensiBulan->count();

        $totalMasuk = $hadirBulanIni + $telatBulanIni;
        $persentaseKedisiplinan = ($totalMasuk > 0)
            ? round(($hadirBulanIni / $totalMasuk) * 100)
            : 100;

        // Query riwayat presensi (sesuai filter bulan)
        $riwayatQuery = Absensi::with('ruangan')
            ->where('peserta_magang_id', $peserta->id);

        if ($selectedBulan !== 'all' && !empty($selectedBulan)) {
            $riwayatQuery->whereYear('tanggal', $selectedTahun)
                         ->whereMonth('tanggal', (int)$selectedBulan);
        }

        $riwayat = $riwayatQuery->orderByDesc('tanggal')
            ->orderByDesc('jam_masuk')
            ->get();

        $ruangans = Ruangan::orderBy('nama_ruangan')->get();

        $daftarBulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April',   '05' => 'Mei',      '06' => 'Juni',
            '07' => 'Juli',    '08' => 'Agustus',  '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        if ($selectedBulan === 'all') {
            $labelPeriode = 'Semua Periode';
        } else {
            $bulanKey = str_pad($selectedBulan, 2, '0', STR_PAD_LEFT);
            $namaBulan = $daftarBulan[$bulanKey] ?? 'Bulan ' . $selectedBulan;
            $labelPeriode = $namaBulan . ' ' . $selectedTahun;
        }

        $jamBukaConfig = Pengaturan::get('jam_masuk_buka', '09:00');
        $jamBatasConfig = Pengaturan::get('jam_masuk_batas', '09:05');
        $jamPulangConfig = Pengaturan::get('jam_pulang_minimal', '17:00');

        $jamSekarangStr = $now->format('H:i:s');
        $isSebelumJam09 = ($jamSekarangStr < ($jamBukaConfig . ':00')) && !$request->has('demo_buka') && !$request->has('demo_telat');

        return view('Mahasiswa.presensi', compact(
            'peserta',
            'hariIni',
            'riwayat',
            'ruangans',
            'hadirBulanIni',
            'telatBulanIni',
            'sakitBulanIni',
            'izinBulanIni',
            'totalPresensiBulanIni',
            'persentaseKedisiplinan',
            'selectedBulan',
            'selectedTahun',
            'daftarBulan',
            'labelPeriode',
            'isHariMinggu',
            'isSebelumJam09',
            'jamBukaConfig',
            'jamBatasConfig',
            'jamPulangConfig'
        ));
    }

    /**
     * Tampilan Audit Presensi & Rekapan Bulanan untuk Admin
     */
    public function adminIndex(Request $request)
    {
        $selectedBulan = $request->input('bulan');
        $selectedTahun = $request->input('tahun', date('Y'));
        $selectedTanggal = $request->input('tanggal');
        $selectedRuangan = $request->input('ruangan_id');
        $searchQuery = $request->input('q');
        $filterCard = $request->input('filter_card', 'all'); // 'all', 'tepat', 'telat', 'pulang_cepat', 'luar_radius'

        // Jika tidak ada parameter filter tanggal/bulan, default ke bulan saat ini
        if (!$request->has('bulan') && !$request->has('tanggal')) {
            $selectedBulan = date('m');
        }

        // Base Query Log Presensi
        $baseQuery = Absensi::with(['peserta.user', 'ruangan']);

        if (!empty($selectedTanggal)) {
            $baseQuery->whereDate('tanggal', $selectedTanggal);
        } elseif ($selectedBulan !== 'all' && !empty($selectedBulan)) {
            $baseQuery->whereYear('tanggal', $selectedTahun)
                      ->whereMonth('tanggal', (int)$selectedBulan);
        }

        if (!empty($selectedRuangan)) {
            $baseQuery->where('ruangan_id', $selectedRuangan);
        }

        if (!empty($searchQuery)) {
            $baseQuery->whereHas('peserta', function ($q) use ($searchQuery) {
                $q->where('nama', 'like', "%{$searchQuery}%")
                  ->orWhere('institusi', 'like', "%{$searchQuery}%")
                  ->orWhere('program', 'like', "%{$searchQuery}%");
            });
        }

        // Hitungan metrik cepat periode terpilih (berdasarkan base query sebelum filter_card)
        $totalHadirHariIni = (clone $baseQuery)->whereIn('status', ['hadir', 'telat'])->count();
        $totalTepatWaktu = (clone $baseQuery)->where('status', 'hadir')->count();
        $totalTelatHariIni = (clone $baseQuery)->where('status', 'telat')->count();
        $totalLuarRadius = (clone $baseQuery)->where(function ($q) {
            $q->where('keterangan', 'like', '%di luar radius%')
              ->orWhere('jarak_meter', '>', 150);
        })->count();
        $totalPulangCepat = (clone $baseQuery)->where(function ($q) {
            $q->where('is_pulang_cepat', true)
              ->orWhereNotNull('alasan_pulang_cepat')
              ->orWhere(fn($sub) => $sub->whereNotNull('jam_keluar')->whereTime('jam_keluar', '<', '17:00:00'));
        })->count();

        // Terapkan filter spesifik jika user menekan salah satu dari 5 Metric Cards
        $detailQuery = clone $baseQuery;

        if ($filterCard === 'tepat') {
            $detailQuery->where('status', 'hadir');
        } elseif ($filterCard === 'telat') {
            $detailQuery->where('status', 'telat');
        } elseif ($filterCard === 'pulang_cepat') {
            $detailQuery->where(function ($q) {
                $q->where('is_pulang_cepat', true)
                  ->orWhereNotNull('alasan_pulang_cepat')
                  ->orWhere(fn($sub) => $sub->whereNotNull('jam_keluar')->whereTime('jam_keluar', '<', '17:00:00'));
            });
        } elseif ($filterCard === 'luar_radius') {
            $detailQuery->where(function ($q) {
                $q->where('keterangan', 'like', '%di luar radius%')
                  ->orWhere('jarak_meter', '>', 150);
            });
        }

        // Marker map GPS berdasarkan hasil filter
        $mapLocations = (clone $detailQuery)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_masuk')
            ->get();

        // Paginated log presensi
        $riwayat = (clone $detailQuery)->orderByDesc('tanggal')->orderByDesc('jam_masuk')->paginate(15)->withQueryString();
        $ruangans = Ruangan::orderBy('nama_ruangan')->get();

        // Daftar nama bulan dalam Bahasa Indonesia
        $daftarBulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April',   '05' => 'Mei',      '06' => 'Juni',
            '07' => 'Juli',    '08' => 'Agustus',  '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        // Format label periode filter
        if (!empty($selectedTanggal)) {
            $metricDateLabel = 'Tanggal ' . Carbon::parse($selectedTanggal)->format('d M Y');
        } elseif ($selectedBulan === 'all') {
            $metricDateLabel = 'Semua Periode';
        } else {
            $bulanKey = str_pad($selectedBulan, 2, '0', STR_PAD_LEFT);
            $namaBulan = $daftarBulan[$bulanKey] ?? 'Bulan ' . $selectedBulan;
            $metricDateLabel = $namaBulan . ' ' . $selectedTahun;
        }

        // Rekapan per Peserta Magang (Hitungan Otomatis Keterlambatan, Pulang Cepat, & GPS Bulanan)
        $pesertaQuery = PesertaMagang::query();
        if (!empty($searchQuery)) {
            $pesertaQuery->where(function($q) use ($searchQuery) {
                $q->where('nama', 'like', "%{$searchQuery}%")
                  ->orWhere('institusi', 'like', "%{$searchQuery}%")
                  ->orWhere('program', 'like', "%{$searchQuery}%");
            });
        }
        $allPeserta = $pesertaQuery->where('status', 'aktif')->orderBy('nama')->get();

        $rekapanPeserta = $allPeserta->map(function ($p) use ($selectedBulan, $selectedTahun, $selectedTanggal, $selectedRuangan) {
            $absQ = Absensi::where('peserta_magang_id', $p->id);

            if (!empty($selectedTanggal)) {
                $absQ->whereDate('tanggal', $selectedTanggal);
            } elseif ($selectedBulan !== 'all' && !empty($selectedBulan)) {
                $absQ->whereYear('tanggal', $selectedTahun)
                     ->whereMonth('tanggal', (int)$selectedBulan);
            }

            if (!empty($selectedRuangan)) {
                $absQ->where('ruangan_id', $selectedRuangan);
            }

            $records = $absQ->get();

            $hadir = $records->where('status', 'hadir')->count();
            $telat = $records->where('status', 'telat')->count(); // Hitungan otomatis telat
            $sakit = $records->where('status', 'sakit')->count();
            $izin  = $records->where('status', 'izin')->count();
            $pulangCepat = $records->filter(fn($r) => $r->is_pulang_cepat || !empty($r->alasan_pulang_cepat) || ($r->jam_keluar && substr($r->jam_keluar, 0, 5) < '17:00'))->count();
            $luarRadius = $records->filter(fn($r) => ($r->jarak_meter && $r->jarak_meter > ($r->ruangan->radius_meter ?? 50)) || str_contains($r->keterangan ?? '', 'di luar radius'))->count();
            $total = $records->count();

            $totalMasuk = $hadir + $telat;
            $kedisiplinan = ($totalMasuk > 0) ? round(($hadir / $totalMasuk) * 100) : 100;

            return (object) [
                'peserta' => $p,
                'hadir' => $hadir,
                'telat' => $telat,
                'sakit' => $sakit,
                'izin' => $izin,
                'pulang_cepat' => $pulangCepat,
                'luar_radius' => $luarRadius,
                'total' => $total,
                'kedisiplinan' => $kedisiplinan,
            ];
        });

        // Filter daftar peserta berdasarkan card jika ada yang diklik
        if ($filterCard === 'tepat') {
            $rekapanPeserta = $rekapanPeserta->filter(fn($item) => $item->hadir > 0);
        } elseif ($filterCard === 'telat') {
            $rekapanPeserta = $rekapanPeserta->filter(fn($item) => $item->telat > 0);
        } elseif ($filterCard === 'pulang_cepat') {
            $rekapanPeserta = $rekapanPeserta->filter(fn($item) => $item->pulang_cepat > 0);
        } elseif ($filterCard === 'luar_radius') {
            $rekapanPeserta = $rekapanPeserta->filter(fn($item) => $item->luar_radius > 0);
        }

        // Urutkan rekapan: yang memiliki keterlambatan/kejadian terbanyak di atas
        $rekapanPeserta = $rekapanPeserta->sortByDesc(function ($item) {
            return ($item->telat * 100) + ($item->pulang_cepat * 50) + ($item->luar_radius * 30) + $item->total;
        });

        return view('Absensi.Index', compact(
            'riwayat',
            'ruangans',
            'mapLocations',
            'totalHadirHariIni',
            'totalTepatWaktu',
            'totalTelatHariIni',
            'totalLuarRadius',
            'totalPulangCepat',
            'metricDateLabel',
            'selectedBulan',
            'selectedTahun',
            'selectedTanggal',
            'selectedRuangan',
            'searchQuery',
            'filterCard',
            'daftarBulan',
            'rekapanPeserta'
        ));
    }

    /**
     * Proses Check-in Masuk / Pengajuan Sakit & Izin
     */
    public function checkin(Request $request)
    {
        $now = Carbon::now('Asia/Jakarta');

        if ($now->isSunday() && !$request->has('force')) {
            return back()->with('error', 'Hari Minggu adalah hari libur operasional. Absensi tidak dapat dilakukan.');
        }

        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->firstOrFail();

        $jenisPresensi = $request->input('jenis_presensi', 'hadir'); // hadir, sakit, izin

        // 1. Penanganan Sakit & Izin
        if (in_array($jenisPresensi, ['sakit', 'izin'])) {
            $request->validate([
                'keterangan' => 'required|string|max:1000',
                'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            ]);

            $lampiranPath = null;
            if ($request->hasFile('lampiran')) {
                $file = $request->file('lampiran');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('uploads/lampiran_absensi');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);
                $lampiranPath = 'uploads/lampiran_absensi/' . $filename;
            }

            $absensi = Absensi::updateOrCreate(
                [
                    'peserta_magang_id' => $peserta->id,
                    'tanggal' => $now->toDateString(),
                ],
                [
                    'jam_masuk' => $now->toTimeString(),
                    'status' => $jenisPresensi, // 'sakit' atau 'izin'
                    'lokasi' => 'Pengajuan ' . ucfirst($jenisPresensi),
                    'keterangan' => $request->keterangan,
                    'lampiran' => $lampiranPath,
                ]
            );

            return back()->with('success', 'Pengajuan ' . ucfirst($jenisPresensi) . ' berhasil dikirim.');
        }

        // 2. Presensi Hadir (GPS Geofencing)
        $jamSekarangStr = $now->format('H:i:s');
        $jamBuka = Pengaturan::get('jam_masuk_buka', '09:00') . ':00';
        $jamBatasTepatWaktu = Pengaturan::get('jam_masuk_batas', '09:05') . ':00';

        // Jika request demo_telat diset, jam_masuk direkam lewat batas
        if ($request->input('demo_telat') == '1') {
            $jamSekarangStr = '09:15:00';
        } elseif ($request->input('demo_buka') == '1') {
            $jamSekarangStr = substr($jamBuka, 0, 5) . ':00';
        }

        // Aturan: Sebelum jam buka tidak bisa absen masuk (kecuali ada flag demo)
        if ($jamSekarangStr < $jamBuka && !$request->has('demo_buka') && !$request->has('demo_telat') && !$request->has('force_open')) {
            $jamBukaDisplay = substr($jamBuka, 0, 5);
            $jamBatasDisplay = substr($jamBatasTepatWaktu, 0, 5);
            return back()->with('error', "Absen masuk belum dibuka. Presensi dimulai pukul {$jamBukaDisplay} – {$jamBatasDisplay} WIB.");
        }

        $data = $request->validate([
            'ruangan_id' => 'required|exists:ruangans,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $ruangan = Ruangan::findOrFail($data['ruangan_id']);

        // Status: Sebelum atau pas jam batas = Hadir (Tepat Waktu). Lewat batas = Telat.
        $isTepatWaktu = ($jamSekarangStr <= $jamBatasTepatWaktu);
        $status = $isTepatWaktu ? 'hadir' : 'telat';

        $jarak = null;
        $batasDisplay = substr($jamBatasTepatWaktu, 0, 5);
        $keterangan = ($status === 'telat')
            ? 'Absen masuk tercatat pukul ' . substr($jamSekarangStr, 0, 5) . " WIB (Lewat dari {$batasDisplay} WIB - Terlambat)."
            : 'Absen masuk tepat waktu (' . substr($jamSekarangStr, 0, 5) . ' WIB).';

        $radiusToleransi = $ruangan->radius_meter ?? 50;

        if ($ruangan->latitude && $ruangan->longitude) {
            $jarak = $this->hitungJarakMeter(
                $data['latitude'],
                $data['longitude'],
                $ruangan->latitude,
                $ruangan->longitude
            );

            if ($jarak > $radiusToleransi) {
                $keterangan .= ' (Di luar radius ' . round($jarak) . ' m dari ' . $ruangan->nama_ruangan . ').';
            } else {
                $keterangan .= ' (Dalam radius ' . round($jarak) . ' m dari ' . $ruangan->nama_ruangan . ').';
            }
        }

        $absensi = Absensi::firstOrNew([
            'peserta_magang_id' => $peserta->id,
            'tanggal' => $now->toDateString(),
        ]);

        $absensi->fill([
            'ruangan_id' => $ruangan->id,
            'jam_masuk' => $absensi->jam_masuk ?? $jamSekarangStr,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'jarak_meter' => $jarak,
            'status' => $status,
            'lokasi' => $ruangan->nama_ruangan,
            'keterangan' => $keterangan,
        ]);

        $absensi->save();

        if ($status === 'telat') {
            return back()->with('warning', 'Absen masuk tercatat pada pukul ' . substr($jamSekarangStr, 0, 5) . ' WIB. Status Anda ditandai Terlambat (lewat dari batas 09:05 WIB).');
        }

        if ($jarak && $jarak > $radiusToleransi) {
            return back()->with('warning', 'Absen masuk tercatat pada pukul ' . substr($jamSekarangStr, 0, 5) . ' WIB, namun lokasi Anda berjarak ' . round($jarak) . ' m (di luar radius izin ' . $radiusToleransi . ' m). Presensi ditandai untuk peninjauan admin.');
        }

        return back()->with('success', 'Berhasil absen masuk pada pukul ' . substr($jamSekarangStr, 0, 5) . ' WIB di ' . $ruangan->nama_ruangan . ' (Tepat Waktu).');
    }

    /**
     * Proses Check-out Pulang (Mendukung Deteksi & Alasan Pulang Cepat Sebelum 17:00 WIB)
     */
    public function checkout(Request $request)
    {
        $now = Carbon::now('Asia/Jakarta');

        if ($now->isSunday() && !$request->has('force')) {
            return back()->with('error', 'Hari Minggu adalah hari libur operasional. Absensi tidak dapat dilakukan.');
        }

        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->firstOrFail();

        $absensi = Absensi::where('peserta_magang_id', $peserta->id)
            ->whereDate('tanggal', $now->toDateString())
            ->first();

        if (!$absensi) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        $jamKeluarStr = $now->format('H:i:s');

        // Dukungan Simulasi Demo Pulang Cepat (14:00 WIB) atau Pulang Normal (17:05 WIB)
        if ($request->input('demo_pulang_cepat') == '1') {
            $jamKeluarStr = '14:00:00';
        } elseif ($request->input('demo_pulang_normal') == '1') {
            $jamKeluarStr = '17:05:00';
        }

        $jamPulangConfig = Pengaturan::get('jam_pulang_minimal', '17:00');
        $jamOperasionalPulang = $jamPulangConfig . ':00';
        $isPulangCepat = ($jamKeluarStr < $jamOperasionalPulang);

        $alasanPulangCepat = null;

        if ($isPulangCepat) {
            $request->validate([
                'alasan_pulang_cepat' => 'required|string|min:3|max:1000',
            ], [
                'alasan_pulang_cepat.required' => "Waktu kepulangan Anda sebelum jam {$jamPulangConfig} WIB (Pulang Cepat). Silakan cantumkan alasan / kendala kepulangan lebih awal Anda.",
                'alasan_pulang_cepat.min' => 'Alasan pulang cepat minimal 3 karakter.',
            ]);

            $alasanPulangCatan = $request->input('alasan_pulang_cepat');
            $alasanPulangCepat = $alasanPulangCatan;
        } else {
            $alasanPulangCepat = $request->input('alasan_pulang_cepat');
        }

        $keteranganExtra = '';
        if ($isPulangCepat) {
            $keteranganExtra = " [⚠️ Pulang Cepat jam " . substr($jamKeluarStr, 0, 5) . " WIB - Alasan: \"{$alasanPulangCepat}\"]";
        } elseif ($jamKeluarStr > '18:00:00') {
            $keteranganExtra = ' [Absen pulang lewat dari 18:00 WIB]';
        }

        $absensi->update([
            'jam_keluar' => $jamKeluarStr,
            'alasan_pulang_cepat' => $alasanPulangCepat ?? $absensi->alasan_pulang_cepat,
            'is_pulang_cepat' => $isPulangCepat || $absensi->is_pulang_cepat,
            'keterangan' => ($absensi->keterangan ?? '') . $keteranganExtra,
        ]);

        if ($isPulangCepat) {
            return back()->with('warning', "Absen Pulang Cepat tercatat pada pukul " . substr($jamKeluarStr, 0, 5) . " WIB (Sebelum jam {$jamPulangConfig} WIB). Alasan kepulangan Anda telah dikirim & diteruskan ke HRD/Admin.");
        }

        if ($jamKeluarStr > '18:00:00') {
            return back()->with('warning', 'Absen pulang dicatat pada pukul ' . substr($jamKeluarStr, 0, 5) . ' WIB (Lewat dari jam 18:00 WIB).');
        }

        return back()->with('success', 'Absen pulang berhasil dicatat pada pukul ' . substr($jamKeluarStr, 0, 5) . ' WIB. Terima kasih atas dedikasi Anda hari ini!');
    }

    /**
     * Rumus Haversine untuk menghitung jarak antara 2 titik koordinat (dalam meter)
     */
    private function hitungJarakMeter($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
