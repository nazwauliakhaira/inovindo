<?php

namespace App\Http\Controllers;

use App\Models\JadwalRuangan;
use App\Models\PesertaMagang;
use App\Models\Ruangan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangans = Ruangan::with(['pesertaMagangsAktif.user', 'pesertaMagangs.user'])
            ->withCount(['absensis'])
            ->orderBy('nama_ruangan')
            ->get();

        $pesertaAktif = PesertaMagang::with(['user', 'ruangan'])
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        $today = Carbon::today();
        $jadwals = JadwalRuangan::with(['ruangan', 'user'])
            ->whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('Ruangan.Index', compact('ruangans', 'jadwals', 'pesertaAktif'));
    }

    public function create()
    {
        $ruangan = new Ruangan();

        return view('Ruangan.Form', compact('ruangan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_meter' => 'nullable|integer|min:10',
            'kapasitas' => 'nullable|integer|min:1',
            'fasilitas' => 'nullable|string',
        ]);

        Ruangan::create($data);

        return redirect()->route('admin.ruangan.index')->with('success', 'Ruangan berhasil ditambahkan dengan titik lokasi GPS.');
    }

    public function edit(Ruangan $ruangan)
    {
        return view('Ruangan.Form', compact('ruangan'));
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $data = $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_meter' => 'nullable|integer|min:10',
            'kapasitas' => 'nullable|integer|min:1',
            'fasilitas' => 'nullable|string',
        ]);

        $ruangan->update($data);

        return redirect()->route('admin.ruangan.index')->with('success', 'Data ruangan & koordinat GPS berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();

        return redirect()->route('admin.ruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }

    /**
     * Booking / Penjadwalan pemakaian ruangan (Proposal Bab 4.6)
     */
    public function storeJadwal(Request $request)
    {
        $data = $request->validate([
            'ruangan_id' => 'required|exists:ruangans,id',
            'judul_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'penanggung_jawab' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // Cek apakah ada jadwal bentrok di ruangan dan jam yang sama
        $bentrok = JadwalRuangan::where('ruangan_id', $data['ruangan_id'])
            ->whereDate('tanggal', $data['tanggal'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('jam_mulai', [$data['jam_mulai'], $data['jam_selesai']])
                  ->orWhereBetween('jam_selesai', [$data['jam_mulai'], $data['jam_selesai']])
                  ->orWhere(function ($sub) use ($data) {
                      $sub->where('jam_mulai', '<=', $data['jam_mulai'])
                          ->where('jam_selesai', '>=', $data['jam_selesai']);
                  });
            })->exists();

        if ($bentrok) {
            return back()->with('error', 'Gagal membooking ruangan: Jadwal bentrok dengan kegiatan lain di ruangan dan waktu yang sama.');
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'disetujui';

        JadwalRuangan::create($data);

        return back()->with('success', 'Jadwal pemakaian ruangan berhasil didaftarkan.');
    }

    public function destroyJadwal(JadwalRuangan $jadwal)
    {
        $jadwal->delete();

        return back()->with('success', 'Jadwal ruangan berhasil dibatalkan.');
    }

    /**
     * Plotting / Penempatan Peserta Magang ke Ruangan Kantor (Mendukung Batch Multi-Select Banyak Peserta)
     */
    public function assignPeserta(Request $request)
    {
        $request->validate([
            'peserta_magang_ids' => 'nullable|array',
            'peserta_magang_ids.*' => 'exists:peserta_magangs,id',
            'peserta_magang_id' => 'nullable|exists:peserta_magangs,id',
            'ruangan_id' => 'nullable|exists:ruangans,id',
        ]);

        $ids = $request->input('peserta_magang_ids', []);
        if (empty($ids) && $request->filled('peserta_magang_id')) {
            $ids = [$request->input('peserta_magang_id')];
        }

        if (empty($ids)) {
            return back()->with('error', 'Silakan pilih setidaknya 1 peserta magang untuk diatur penempatannya.');
        }

        $ruanganId = $request->input('ruangan_id') ?: null;
        $ruanganTarget = null;
        $ruanganNama = 'Tanpa Penempatan Ruangan (Lepas Penempatan)';

        if ($ruanganId) {
            $ruanganTarget = Ruangan::with(['pesertaMagangsAktif'])->findOrFail($ruanganId);
            $ruanganNama = $ruanganTarget->nama_ruangan;

            $pesertaDipilih = PesertaMagang::whereIn('id', $ids)->get();
            $pesertaDipilihAktif = $pesertaDipilih->where('status', 'aktif');
            $existingAktif = $ruanganTarget->pesertaMagangsAktif->whereNotIn('id', $ids);

            $kapasitasMaks = $ruanganTarget->kapasitas ?? 20;
            $totalSetelahAssign = $existingAktif->count() + $pesertaDipilihAktif->count();

            // 1. Validasi Kapasitas Berdasarkan Siswa Aktif
            if ($totalSetelahAssign > $kapasitasMaks) {
                $sisaKapasitas = max(0, $kapasitasMaks - $existingAktif->count());
                return back()->with('error', "Gagal menempatkan peserta: Kapasitas ruangan '{$ruanganTarget->nama_ruangan}' ({$kapasitasMaks} orang) tidak mencukupi! Saat ini sudah ada {$existingAktif->count()} siswa aktif, sisa kuota hanya {$sisaKapasitas} orang, sedangkan yang ingin dialokasikan sejumlah {$pesertaDipilihAktif->count()} siswa aktif.");
            }

            // 2. Validasi 1 Ruangan Maksimal Diisi 2 Sekolah / Kampus
            $sekolahExisting = $existingAktif->pluck('institusi')->filter()->map(fn($s) => trim($s))->unique();
            $sekolahBaru = $pesertaDipilihAktif->pluck('institusi')->filter()->map(fn($s) => trim($s))->unique();
            $gabunganSekolah = $sekolahExisting->merge($sekolahBaru)->unique()->values();

            if ($gabunganSekolah->count() > 2) {
                $daftarSekolahStr = $gabunganSekolah->implode(', ');
                return back()->with('error', "Gagal menempatkan peserta: 1 ruangan maksimal hanya boleh diisi oleh 2 sekolah/institusi berbeda (dengan catatan kapasitas tercukupi)! Kombinasi yang dihasilkan berjumlah {$gabunganSekolah->count()} sekolah: {$daftarSekolahStr}.");
            }
        }

        // Update sekaligus seluruh peserta yang dipilih
        PesertaMagang::whereIn('id', $ids)->update(['ruangan_id' => $ruanganId]);
        $totalCount = count($ids);

        return back()->with('success', "Penempatan ruangan berhasil diatur! Total {$totalCount} peserta magang telah dialokasikan ke: {$ruanganNama}.");
    }

    /**
     * Tampilan Ruangan & Booking untuk Peserta Magang
     */
    public function mahasiswaIndex()
    {
        $user = Auth::user();
        $peserta = PesertaMagang::with(['ruangan.pesertaMagangs.user'])
            ->where('user_id', $user->id)
            ->first();

        $ruanganSaya = $peserta ? $peserta->ruangan : null;

        $ruangans = Ruangan::with(['pesertaMagangs.user'])
            ->withCount('pesertaMagangs')
            ->orderBy('nama_ruangan')
            ->get();

        $today = Carbon::today();
        $jadwals = JadwalRuangan::with(['ruangan', 'user'])
            ->whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $temanSeruangan = $ruanganSaya
            ? PesertaMagang::where('ruangan_id', $ruanganSaya->id)->where('id', '!=', $peserta->id)->with('user')->get()
            : collect();

        $bookingRuanganSaya = ($ruanganSaya && $jadwals->count() > 0)
            ? $jadwals->where('ruangan_id', $ruanganSaya->id)
            : collect();

        return view('Mahasiswa.ruangan', compact(
            'peserta',
            'ruangans',
            'jadwals',
            'ruanganSaya',
            'temanSeruangan',
            'bookingRuanganSaya'
        ));
    }
}
