<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\User;
use App\Models\PesertaMagang;
use App\Models\PerformaPeserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    // ==========================================
    // ADMIN METHODS
    // ==========================================

    public function adminIndex(Request $request)
    {
        $query = Tugas::with(['user.pesertaMagang']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tipe_pengajuan')) {
            $query->where('tipe_pengajuan', $request->tipe_pengajuan);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('judul_tugas', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $tugas = $query->orderByDesc('created_at')->paginate(12)->withQueryString();
        $users = User::where('role', 'mahasiswa')->with('pesertaMagang')->get();

        $totalTugas = Tugas::count();
        $totalMenungguReview = Tugas::whereIn('status', ['menunggu_review', 'dikerjakan'])->count();
        $totalPerluRevisi = Tugas::where('status', 'revisi')->count();
        $totalSelesai = Tugas::where('status', 'selesai')->count();

        return view('Admin.Tugas.index', compact(
            'tugas',
            'users',
            'totalTugas',
            'totalMenungguReview',
            'totalPerluRevisi',
            'totalSelesai'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'nullable|date',
        ]);

        Tugas::create([
            'user_id' => $request->user_id,
            'tipe_pengajuan' => 'instruksi_mentor',
            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->filled('deadline') ? \Carbon\Carbon::parse($request->deadline) : null,
            'status' => 'diberikan'
        ]);

        return back()->with('success', 'Tugas baru dari mentor berhasil diberikan ke peserta magang.');
    }

    public function nilai(Request $request, Tugas $tugas)
    {
        $request->validate([
            'status' => 'required|in:selesai,revisi,dikerjakan',
            'nilai' => 'nullable|integer|min:0|max:100',
            'catatan_mentor' => 'nullable|string|max:1000',
            'catatan_revisi' => 'nullable|string|max:1000',
            'deadline' => 'nullable|date',
        ]);

        $status = $request->status;
        $nilai = ($status === 'selesai') ? ($request->nilai ?? 100) : $tugas->nilai;

        $tugas->update([
            'status' => $status,
            'nilai' => $nilai,
            'catatan_mentor' => $request->catatan_mentor,
            'catatan_revisi' => ($status === 'revisi') ? $request->catatan_revisi : null,
            'deadline' => $request->filled('deadline') ? \Carbon\Carbon::parse($request->deadline) : $tugas->deadline,
        ]);

        // Rekalkulasi Skor Tugas pada Performa Peserta secara otomatis
        $this->updateSkorTugasPeserta($tugas->user_id);

        $msg = match($status) {
            'selesai' => "Tugas \"{$tugas->judul_tugas}\" berhasil dinilai (Skor: {$nilai}) dan ditandai Selesai.",
            'revisi' => "Status tugas \"{$tugas->judul_tugas}\" diubah menjadi Perlu Revisi dengan catatan perbaikan.",
            default => "Status tugas berhasil diperbarui."
        };

        return back()->with('success', $msg);
    }

    public function destroy(Tugas $tugas)
    {
        if ($tugas->berkas_hasil && Storage::disk('public')->exists($tugas->berkas_hasil)) {
            Storage::disk('public')->delete($tugas->berkas_hasil);
        }
        $userId = $tugas->user_id;
        $tugas->delete();

        $this->updateSkorTugasPeserta($userId);

        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    // ==========================================
    // MAHASISWA / PESERTA MAGANG METHODS
    // ==========================================

    public function mahasiswaIndex()
    {
        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        $tugas = Tugas::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $totalTugas = $tugas->count();
        $totalSelesai = $tugas->where('status', 'selesai')->count();
        $totalMenunggu = $tugas->whereIn('status', ['menunggu_review', 'dikerjakan'])->count();
        $totalRevisi = $tugas->where('status', 'revisi')->count();

        $avgNilai = $totalSelesai > 0 ? round($tugas->where('status', 'selesai')->avg('nilai')) : 0;

        return view('Mahasiswa.tugas', compact(
            'tugas',
            'peserta',
            'totalTugas',
            'totalSelesai',
            'totalMenunggu',
            'totalRevisi',
            'avgNilai'
        ));
    }

    /**
     * Helper privat untuk otomatis memformat URL / link hasil
     */
    private function formatUrl(?string $url): ?string
    {
        if (empty($url)) return null;
        $url = trim($url);

        // Jika sudah diawali http://, https://, file:///, file:/, ftp://
        if (preg_match('~^(https?|file|ftp)://~i', $url) || preg_match('~^file:~i', $url)) {
            return $url;
        }

        // Jika berbentuk path file Windows lokal (misal C:\Users\... atau C:/Users/...)
        if (preg_match('~^[a-zA-Z]:[\\\\/]~', $url)) {
            return 'file:///' . str_replace('\\', '/', $url);
        }

        // Jika berupa nama domain seperti github.com, drive.google.com, figma.com
        if (str_contains($url, '.')) {
            return 'https://' . $url;
        }

        return $url;
    }

    /**
     * Peserta Magang Membuat Target / Laporan Tugas Mandiri Hari Ini
     */
    public function mahasiswaStore(Request $request)
    {
        if ($request->filled('link_hasil')) {
            $request->merge(['link_hasil' => $this->formatUrl($request->link_hasil)]);
        }

        $request->validate([
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:2000',
            'link_hasil' => 'nullable|string|max:1000',
            'berkas_hasil' => 'nullable|file|mimes:pdf,zip,rar,doc,docx,png,jpg,jpeg|max:15360',
        ], [
            'judul_tugas.required' => 'Judul atau target pekerjaan hari ini wajib diisi.',
            'deskripsi.required' => 'Penjelasan progres pekerjaan wajib diisi.',
            'berkas_hasil.max' => 'Ukuran berkas hasil maksimal 15MB.',
        ]);

        $user = Auth::user();

        $berkasPath = null;
        if ($request->hasFile('berkas_hasil')) {
            $berkasPath = $request->file('berkas_hasil')->store('berkas_tugas', 'public');
        }

        Tugas::create([
            'user_id' => $user->id,
            'tipe_pengajuan' => 'mandiri',
            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'link_hasil' => $request->link_hasil,
            'berkas_hasil' => $berkasPath,
            'dikumpulkan_at' => now(),
            'status' => 'menunggu_review',
        ]);

        return back()->with('success', 'Tugas/Target pekerjaan hari ini berhasil dikirim! Menunggu pemeriksaan & penilaian dari mentor.');
    }

    /**
     * Peserta Mengumpulkan Hasil Tugas dari Mentor
     */
    public function submit(Request $request, Tugas $tugas)
    {
        if ($tugas->user_id !== Auth::id()) {
            abort(403);
        }

        if ($request->filled('link_hasil')) {
            $request->merge(['link_hasil' => $this->formatUrl($request->link_hasil)]);
        }

        $request->validate([
            'link_hasil' => 'nullable|string|max:1000',
            'berkas_hasil' => 'nullable|file|mimes:pdf,zip,rar,doc,docx,png,jpg,jpeg|max:15360',
        ]);

        $berkasPath = $tugas->berkas_hasil;
        if ($request->hasFile('berkas_hasil')) {
            if ($berkasPath && Storage::disk('public')->exists($berkasPath)) {
                Storage::disk('public')->delete($berkasPath);
            }
            $berkasPath = $request->file('berkas_hasil')->store('berkas_tugas', 'public');
        }

        $tugas->update([
            'link_hasil' => $request->link_hasil ?? $tugas->link_hasil,
            'berkas_hasil' => $berkasPath,
            'dikumpulkan_at' => now(),
            'status' => 'menunggu_review',
        ]);

        return back()->with('success', 'Hasil pekerjaan berhasil dikumpulkan ke mentor untuk diperiksa.');
    }

    /**
     * Peserta Mengunggah Ulang Hasil Tugas (Revisi)
     */
    public function resubmit(Request $request, Tugas $tugas)
    {
        if ($tugas->user_id !== Auth::id()) {
            abort(403);
        }

        if ($request->filled('link_hasil')) {
            $request->merge(['link_hasil' => $this->formatUrl($request->link_hasil)]);
        }

        $request->validate([
            'link_hasil' => 'nullable|string|max:1000',
            'berkas_hasil' => 'nullable|file|mimes:pdf,zip,rar,doc,docx,png,jpg,jpeg|max:15360',
            'catatan_perbaikan' => 'nullable|string|max:1000',
        ]);

        $berkasPath = $tugas->berkas_hasil;
        if ($request->hasFile('berkas_hasil')) {
            if ($berkasPath && Storage::disk('public')->exists($berkasPath)) {
                Storage::disk('public')->delete($berkasPath);
            }
            $berkasPath = $request->file('berkas_hasil')->store('berkas_tugas', 'public');
        }

        $deskripsiBaru = $tugas->deskripsi;
        if ($request->filled('catatan_perbaikan')) {
            $deskripsiBaru .= "\n\n[Catatan Revisi Peserta]: " . $request->catatan_perbaikan;
        }

        $tugas->update([
            'deskripsi' => $deskripsiBaru,
            'link_hasil' => $request->link_hasil ?? $tugas->link_hasil,
            'berkas_hasil' => $berkasPath,
            'dikumpulkan_at' => now(),
            'status' => 'menunggu_review',
        ]);

        return back()->with('success', 'Hasil revisi tugas berhasil dikirim ulang! Menunggu review mentor.');
    }

    /**
     * Peserta Magang Mengedit Laporan Tugas yang Telah Dibuat
     */
    public function mahasiswaUpdate(Request $request, Tugas $tugas)
    {
        if ($tugas->user_id !== Auth::id()) {
            abort(403);
        }

        if ($request->filled('link_hasil')) {
            $request->merge(['link_hasil' => $this->formatUrl($request->link_hasil)]);
        }

        $request->validate([
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:2000',
            'link_hasil' => 'nullable|string|max:1000',
            'berkas_hasil' => 'nullable|file|mimes:pdf,zip,rar,doc,docx,png,jpg,jpeg|max:15360',
        ]);

        $berkasPath = $tugas->berkas_hasil;
        if ($request->hasFile('berkas_hasil')) {
            if ($berkasPath && Storage::disk('public')->exists($berkasPath)) {
                Storage::disk('public')->delete($berkasPath);
            }
            $berkasPath = $request->file('berkas_hasil')->store('berkas_tugas', 'public');
        }

        $tugas->update([
            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'link_hasil' => $request->link_hasil,
            'berkas_hasil' => $berkasPath,
            'dikumpulkan_at' => now(),
        ]);

        return back()->with('success', 'Laporan tugas berhasil diperbarui!');
    }

    /**
     * Peserta Magang Menghapus Laporan Tugas
     */
    public function mahasiswaDestroy(Tugas $tugas)
    {
        if ($tugas->user_id !== Auth::id()) {
            abort(403);
        }

        if ($tugas->berkas_hasil && Storage::disk('public')->exists($tugas->berkas_hasil)) {
            Storage::disk('public')->delete($tugas->berkas_hasil);
        }

        $userId = $tugas->user_id;
        $tugas->delete();

        $this->updateSkorTugasPeserta($userId);

        return back()->with('success', 'Laporan tugas berhasil dihapus!');
    }

    /**
     * Internal Helper: Update Rata-rata Skor Tugas Peserta di Performa
     */
    private function updateSkorTugasPeserta($userId)
    {
        $peserta = PesertaMagang::where('user_id', $userId)->first();
        if (!$peserta) return;

        $completedTasks = Tugas::where('user_id', $userId)
            ->where('status', 'selesai')
            ->whereNotNull('nilai')
            ->get();

        if ($completedTasks->count() > 0) {
            $avgSkor = round($completedTasks->avg('nilai'), 1);

            $periode = now()->format('Y-m');
            $perf = PerformaPeserta::where('peserta_magang_id', $peserta->id)
                ->where('periode', $periode)
                ->first();

            if ($perf) {
                $skorKehadiran = $perf->skor_kehadiran ?? 85;
                $skorEvaluasi = $perf->skor_evaluasi ?? 85;
                $skorTotal = round(($skorKehadiran * 0.4) + ($avgSkor * 0.3) + ($skorEvaluasi * 0.3), 1);

                $perf->update([
                    'skor_tugas' => $avgSkor,
                    'skor_total' => $skorTotal,
                ]);
            }
        }
    }
}
