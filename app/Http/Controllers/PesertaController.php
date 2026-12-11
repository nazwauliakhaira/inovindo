<?php

namespace App\Http\Controllers;

use App\Models\PesertaMagang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $query = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->with(['user', 'latestPerforma']);

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('institusi', 'like', "%{$search}%")
                  ->orWhere('program', 'like', "%{$search}%")
                  ->orWhere('divisi_pilihan', 'like', "%{$search}%");
            });
        }

        if ($program = $request->get('program')) {
            $query->where(function($q) use ($program) {
                $q->where('program', $program)->orWhere('divisi_pilihan', $program);
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($statusPengajuan = $request->get('status_pengajuan')) {
            $query->where('status_pengajuan', $statusPengajuan);
        }

        $pesertas = $query
            ->orderByRaw("CASE status_pengajuan WHEN 'Diproses' THEN 0 WHEN 'Belum Lengkap' THEN 1 WHEN 'Diterima' THEN 2 WHEN 'Ditolak' THEN 3 ELSE 4 END")
            ->orderByDesc('updated_at')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();
        $programs = PesertaMagang::whereNotNull('program')->distinct()->pluck('program');

        $totalPermintaanDiproses = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->where('status_pengajuan', 'Diproses')->count();

        $totalDiterima = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->where('status_pengajuan', 'Diterima')->count();

        $totalDitolak = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->where('status_pengajuan', 'Ditolak')->count();

        return view('Peserta.Index', compact(
            'pesertas',
            'programs',
            'totalPermintaanDiproses',
            'totalDiterima',
            'totalDitolak'
        ));
    }

    /**
     * Memproses ACC / Verifikasi Pengajuan Permintaan Magang oleh Admin/HRD
     */
    public function accStatus(Request $request, PesertaMagang $peserta)
    {
        $data = $request->validate([
            'status_pengajuan' => 'required|string|in:Belum Lengkap,Diproses,Diterima,Ditolak',
            'divisi_pilihan' => 'nullable|string|max:255',
            'wawancara_at' => 'nullable',
            'catatan_hrd' => 'nullable|string|max:1000',
        ]);

        $status = $peserta->status;
        if ($data['status_pengajuan'] === 'Diterima') {
            $status = 'aktif';
        }

        $peserta->update([
            'status_pengajuan' => $data['status_pengajuan'],
            'status' => $status,
            'divisi_pilihan' => $data['divisi_pilihan'] ?? $peserta->divisi_pilihan,
            'program' => $data['divisi_pilihan'] ?? $peserta->program,
            'wawancara_at' => !empty($data['wawancara_at']) ? \Carbon\Carbon::parse($data['wawancara_at']) : $peserta->wawancara_at,
            'catatan_hrd' => $data['catatan_hrd'] ?? $peserta->catatan_hrd,
        ]);

        $statusText = match($data['status_pengajuan']) {
            'Diterima' => 'Disetujui (ACC & Penempatan Diterima)',
            'Diproses' => 'Sedang Diproses (Verifikasi HRD)',
            'Ditolak' => 'Ditolak',
            default => 'Belum Lengkap'
        };

        return back()->with('success', "Permintaan magang {$peserta->nama} telah berhasil diperbarui ke status: {$statusText}.");
    }

    public function create()
    {
        $peserta = new PesertaMagang();

        return view('Peserta.form', compact('peserta'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'nullable|in:mahasiswa,admin',
            'institusi' => 'nullable|string|max:255',
            'program' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:50',
            'periode_mulai' => 'nullable|date',
            'periode_selesai' => 'nullable|date',
            'status' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
        ]);

        $role = $data['role'] ?? 'mahasiswa';

        $user = User::create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
        ]);

        if ($role === 'mahasiswa') {
            PesertaMagang::create([
                'user_id' => $user->id,
                'nama' => $data['nama'],
                'email' => $data['email'],
                'institusi' => $data['institusi'] ?? null,
                'universitas' => $data['institusi'] ?? null,
                'program' => $data['program'] ?? null,
                'jurusan' => $data['program'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'periode_mulai' => $data['periode_mulai'] ?? null,
                'periode_selesai' => $data['periode_selesai'] ?? null,
                'tanggal_mulai' => $data['periode_mulai'] ?? null,
                'tanggal_selesai' => $data['periode_selesai'] ?? null,
                'status' => $data['status'] ?? 'aktif',
                'alamat' => $data['alamat'] ?? null,
            ]);
        }

        return redirect()->route('admin.peserta.index')->with('success', "Pengguna baru ($role) berhasil didaftarkan.");
    }

    /**
     * Menampilkan Direktori Data Peserta Magang (Lihat Data)
     */
    public function dataPeserta(Request $request)
    {
        $query = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->with(['user', 'ruangan', 'latestPerforma'])
          ->withCount('absensis');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('institusi', 'like', "%{$search}%")
                  ->orWhere('universitas', 'like', "%{$search}%")
                  ->orWhere('program', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%")
                  ->orWhere('divisi_pilihan', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('nisn_nim_nip', 'like', "%{$search}%");
            });
        }

        if ($program = $request->get('program')) {
            $query->where(function($q) use ($program) {
                $q->where('program', $program)->orWhere('divisi_pilihan', $program);
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($ruanganId = $request->get('ruangan_id')) {
            $query->where('ruangan_id', $ruanganId);
        }

        $pesertas = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        $programs = PesertaMagang::whereNotNull('program')->distinct()->pluck('program');
        $ruangans = \App\Models\Ruangan::all();

        $totalPeserta = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->count();

        $totalAktif = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->where('status', 'aktif')->count();

        $totalKampus = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->where(function($q) {
            $q->whereNotNull('institusi')->orWhereNotNull('universitas');
        })->distinct()->count('institusi');

        $totalDitempatkan = PesertaMagang::whereHas('user', function($q) {
            $q->where('role', '!=', 'admin');
        })->whereNotNull('ruangan_id')->count();

        return view('Peserta.Data', compact(
            'pesertas',
            'programs',
            'ruangans',
            'totalPeserta',
            'totalAktif',
            'totalKampus',
            'totalDitempatkan'
        ));
    }

    public function edit(PesertaMagang $peserta)
    {
        return redirect()->route('admin.peserta.index')->with('warning', 'Fitur edit data peserta magang oleh admin telah dinonaktifkan. Peserta magang dapat mengedit biodata mereka sendiri melalui menu Profil Saya.');
    }

    public function update(Request $request, PesertaMagang $peserta)
    {
        return redirect()->route('admin.peserta.index')->with('warning', 'Fitur edit data peserta magang oleh admin telah dinonaktifkan.');
    }

    public function destroy(PesertaMagang $peserta)
    {
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::id() === $peserta->user_id) {
            return redirect()->back()->with('error', '⚠️ Anda tidak dapat menghapus akun Anda sendiri yang sedang digunakan saat ini.');
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($peserta) {
                $userId = $peserta->user_id;
                $user = $peserta->user;

                // Delete related records in all tables linked by peserta_magang_id
                \App\Models\Absensi::where('peserta_magang_id', $peserta->id)->delete();
                \App\Models\PerformaPeserta::where('peserta_magang_id', $peserta->id)->delete();
                \App\Models\Feedback::where('peserta_magang_id', $peserta->id)->delete();

                // Delete related records in all tables linked by user_id
                if ($userId) {
                    \Illuminate\Support\Facades\DB::table('tugas')->where('user_id', $userId)->delete();
                    \Illuminate\Support\Facades\DB::table('absensi_briefings')->where('user_id', $userId)->delete();
                    \Illuminate\Support\Facades\DB::table('sertifikats')->where('user_id', $userId)->delete();
                    \Illuminate\Support\Facades\DB::table('tagihans')->where('user_id', $userId)->delete();
                    \Illuminate\Support\Facades\DB::table('feedbacks')->where('user_id', $userId)->delete();
                    \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $userId)->delete();
                }

                // Delete password reset tokens if any
                if ($peserta->email) {
                    \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $peserta->email)->delete();
                }
                if ($user && $user->email) {
                    \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $user->email)->delete();
                }

                // Delete physical files
                $files = [$peserta->foto, $peserta->surat_pengantar, $peserta->transkrip_nilai, $peserta->berkas_pendukung];
                foreach ($files as $filePath) {
                    if (!empty($filePath)) {
                        $cleanPath = ltrim(str_replace(['storage/', 'uploads/'], '', $filePath), '/');
                        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($cleanPath);
                        }
                    }
                }

                // Force delete PesertaMagang record
                $peserta->delete();

                // Force delete User record
                if ($user && $user->id !== \Illuminate\Support\Facades\Auth::id() && $user->role !== 'admin') {
                    $user->delete();
                } elseif ($userId && $userId !== \Illuminate\Support\Facades\Auth::id()) {
                    \App\Models\User::where('id', $userId)->where('role', '!=', 'admin')->delete();
                }
            });

            return redirect()->back()->with('success', "Data peserta magang {$peserta->nama} beserta seluruh berkas dan akun loginnya telah berhasil dihapus secara permanen.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', '⚠️ Gagal menghapus data peserta magang: ' . $e->getMessage());
        }
    }
}
