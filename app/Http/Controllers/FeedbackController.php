<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\PesertaMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Tampilan Kirim & Riwayat Feedback untuk Peserta Magang
     */
    public function mahasiswaIndex()
    {
        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        $feedbacks = Feedback::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $hasSubmitted = $feedbacks->isNotEmpty();
        $myFeedback = $feedbacks->first();

        return view('Mahasiswa.feedback', compact('feedbacks', 'peserta', 'hasSubmitted', 'myFeedback'));
    }

    /**
     * Simpan Masukan dari Peserta Magang (Maksimal 1 Kali per Peserta)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        // Pengecekan: Feedback / Testimoni tidak bisa lebih dari 1 kali
        $alreadySubmitted = Feedback::where('user_id', $user->id)
            ->when($peserta, fn($q) => $q->orWhere('peserta_magang_id', $peserta->id))
            ->exists();

        if ($alreadySubmitted) {
            return back()->with('error', '⚠️ Anda telah mengirimkan testimoni / feedback sebelumnya. Pengiriman masukan dibatasi maksimal 1 kali untuk setiap peserta magang.');
        }

        $data = $request->validate([
            'kategori' => 'required|string|max:100',
            'pesan' => 'required|string|min:5|max:2000',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_anonim' => 'nullable|boolean',
        ]);

        Feedback::create([
            'user_id' => $user->id,
            'peserta_magang_id' => $peserta ? $peserta->id : null,
            'kategori' => $data['kategori'],
            'pesan' => $data['pesan'],
            'rating' => $data['rating'] ?? 5,
            'is_anonim' => $request->has('is_anonim'),
            'status' => 'terkirim',
        ]);

        return back()->with('success', '🎉 Testimoni & masukan Anda berhasil dikirim ke Admin Inovindo Academy! Terima kasih atas partisipasi Anda.');
    }

    /**
     * Tampilan Manajemen Feedback di Sisi Admin
     */
    public function adminIndex(Request $request)
    {
        $query = Feedback::with(['user', 'peserta']);

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('pesan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $feedbacks = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        $totalFeedback = Feedback::count();
        $totalBelumDibaca = Feedback::where('status', 'terkirim')->count();
        $totalDitindaklanjuti = Feedback::where('status', 'ditindaklanjuti')->count();
        $avgRating = Feedback::avg('rating') ? round(Feedback::avg('rating'), 1) : 5.0;

        return view('Admin.Feedback.Index', compact(
            'feedbacks',
            'totalFeedback',
            'totalBelumDibaca',
            'totalDitindaklanjuti',
            'avgRating'
        ));
    }

    /**
     * Admin Balas / Tindaklanjuti Feedback
     */
    public function adminBalas(Request $request, Feedback $feedback)
    {
        $request->validate([
            'balasan_admin' => 'required|string|max:2000',
        ]);

        $feedback->update([
            'balasan_admin' => $request->balasan_admin,
            'status' => 'ditindaklanjuti',
            'dibalas_pada' => now(),
        ]);

        return back()->with('success', 'Tanggapan masukan berhasil disimpan dan dikirimkan ke peserta.');
    }

    /**
     * Hapus Feedback oleh Admin
     */
    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return back()->with('success', 'Masukan berhasil dihapus dari sistem.');
    }
}
