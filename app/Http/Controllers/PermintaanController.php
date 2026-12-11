<?php

namespace App\Http\Controllers;

use App\Models\PesertaMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PermintaanController extends Controller
{
    /**
     * Menampilkan halaman status pengajuan dan formulir ungah berkas permintaan magang
     */
    public function index()
    {
        $user = Auth::user();

        $peserta = PesertaMagang::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama' => $user->name,
                'email' => $user->email,
                'status_pengajuan' => 'Belum Lengkap'
            ]
        );

        return view('Mahasiswa.permintaan-magang', compact('peserta'));
    }

    /**
     * Memproses unggah berkas permohonan magang
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('warning', 'Silakan masuk terlebih dahulu.');
        }

        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        if (!$peserta) {
            $peserta = PesertaMagang::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'status_pengajuan' => 'Belum Lengkap',
                'status' => 'aktif',
                'divisi_pilihan' => 'Web Development'
            ]);
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'divisi_pilihan' => 'nullable|string|max:255',
            'surat_pengantar' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'transkrip_nilai' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,zip,rar,doc,docx,jpg,jpeg,png|max:5120',
            'link_cv' => 'nullable|url|max:500',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'surat_pengantar.mimes' => 'Surat Pengantar harus berupa file PDF, DOC, DOCX, JPG, atau PNG.',
            'surat_pengantar.max' => 'Ukuran Surat Pengantar maksimal 5MB.',
            'transkrip_nilai.mimes' => 'Transkrip Nilai harus berupa file PDF, DOC, DOCX, JPG, atau PNG.',
            'transkrip_nilai.max' => 'Ukuran Transkrip Nilai maksimal 5MB.',
            'berkas_pendukung.max' => 'Ukuran Berkas Pendukung maksimal 5MB.',
            'link_cv.url' => 'Format URL link CV / Portofolio tidak valid (contoh: https://linkedin.com/in/nama).',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $peserta->divisi_pilihan = $request->divisi_pilihan ?? $peserta->divisi_pilihan ?? 'Web Development';

            if ($request->filled('link_cv')) {
                $peserta->link_cv = $request->link_cv;
            }

            if ($request->filled('catatan')) {
                $peserta->tentang_saya = $request->catatan;
            }

            $destinationPath = public_path('uploads/berkas_magang');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Upload Surat Pengantar
            if ($request->hasFile('surat_pengantar')) {
                $file = $request->file('surat_pengantar');
                $filename = 'surat_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationPath, $filename);
                $peserta->surat_pengantar = 'uploads/berkas_magang/' . $filename;
            }

            // Upload Transkrip Nilai
            if ($request->hasFile('transkrip_nilai')) {
                $file = $request->file('transkrip_nilai');
                $filename = 'transkrip_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationPath, $filename);
                $peserta->transkrip_nilai = 'uploads/berkas_magang/' . $filename;
            }

            // Upload Berkas Pendukung
            if ($request->hasFile('berkas_pendukung')) {
                $file = $request->file('berkas_pendukung');
                $filename = 'pendukung_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationPath, $filename);
                $peserta->berkas_pendukung = 'uploads/berkas_magang/' . $filename;
            }

            $hasAnyBerkas = !empty($peserta->surat_pengantar)
                || !empty($peserta->transkrip_nilai)
                || !empty($peserta->berkas_pendukung)
                || !empty($peserta->link_cv);

            if (!$hasAnyBerkas) {
                $missingMsg = 'Harap unggah minimal Surat Pengantar atau berkas pendukung sebelum mengirim pengajuan magang.';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $missingMsg,
                    ], 422);
                }

                return redirect()->back()
                    ->withErrors(['surat_pengantar' => $missingMsg])
                    ->withInput();
            }

            // Update status pengajuan ke 'Diproses' jika berkas atau portofolio sudah dilampirkan
            if ($peserta->status_pengajuan !== 'Diterima') {
                $peserta->status_pengajuan = 'Diproses';
            }

            $peserta->save();

            $successMsg = '🎉 Berkas permohonan magang Anda berhasil disimpan & dikirim ke HRD Inovindo!';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => $successMsg
                ]);
            }

            return redirect('/peserta-magang/permintaan-magang')
                ->with('success', $successMsg);

        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan berkas: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', '⚠️ Gagal menyimpan berkas: ' . $e->getMessage())
                ->withInput();
        }
    }
}
