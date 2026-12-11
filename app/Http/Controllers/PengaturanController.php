<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Tampilan Manajemen Jam Kerja & Presensi untuk Admin
     */
    public function index()
    {
        $jamMasukBuka = Pengaturan::get('jam_masuk_buka', '09:00');
        $jamMasukBatas = Pengaturan::get('jam_masuk_batas', '09:05');
        $jamPulangMinimal = Pengaturan::get('jam_pulang_minimal', '17:00');
        $toleransiMenit = Pengaturan::get('toleransi_menit', 5);

        $briefingPagiMulai = Pengaturan::get('briefing_pagi_mulai', '09:00');
        $briefingPagiSelesai = Pengaturan::get('briefing_pagi_selesai', '11:00');
        $briefingSoreMulai = Pengaturan::get('briefing_sore_mulai', '17:00');
        $briefingSoreSelesai = Pengaturan::get('briefing_sore_selesai', '19:00');

        return view('Admin.Pengaturan.jam-kerja', compact(
            'jamMasukBuka',
            'jamMasukBatas',
            'jamPulangMinimal',
            'toleransiMenit',
            'briefingPagiMulai',
            'briefingPagiSelesai',
            'briefingSoreMulai',
            'briefingSoreSelesai'
        ));
    }

    /**
     * Simpan Perubahan Pengaturan Jam Kerja & Presensi
     */
    public function update(Request $request)
    {
        $request->validate([
            'jam_masuk_buka' => 'required|date_format:H:i',
            'jam_masuk_batas' => 'required|date_format:H:i',
            'jam_pulang_minimal' => 'required|date_format:H:i',
            'toleransi_menit' => 'nullable|integer|min:0|max:60',
            'briefing_pagi_mulai' => 'nullable|date_format:H:i',
            'briefing_pagi_selesai' => 'nullable|date_format:H:i',
            'briefing_sore_mulai' => 'nullable|date_format:H:i',
            'briefing_sore_selesai' => 'nullable|date_format:H:i',
        ], [
            'jam_masuk_buka.required' => 'Jam buka presensi masuk wajib diisi.',
            'jam_masuk_batas.required' => 'Batas jam tepat waktu wajib diisi.',
            'jam_pulang_minimal.required' => 'Jam pulang minimal wajib diisi.',
        ]);

        Pengaturan::set('jam_masuk_buka', $request->jam_masuk_buka, 'Jam Buka Presensi Masuk', 'time');
        Pengaturan::set('jam_masuk_batas', $request->jam_masuk_batas, 'Batas Tepat Waktu (Jam Masuk)', 'time');
        Pengaturan::set('jam_pulang_minimal', $request->jam_pulang_minimal, 'Jam Pulang Minimal', 'time');
        
        if ($request->filled('toleransi_menit')) {
            Pengaturan::set('toleransi_menit', $request->toleransi_menit, 'Toleransi Keterlambatan (Menit)', 'number');
        }

        if ($request->filled('briefing_pagi_mulai')) {
            Pengaturan::set('briefing_pagi_mulai', $request->briefing_pagi_mulai, 'Jam Buka Briefing Pagi', 'time');
        }
        if ($request->filled('briefing_pagi_selesai')) {
            Pengaturan::set('briefing_pagi_selesai', $request->briefing_pagi_selesai, 'Batas Tutup Briefing Pagi', 'time');
        }
        if ($request->filled('briefing_sore_mulai')) {
            Pengaturan::set('briefing_sore_mulai', $request->briefing_sore_mulai, 'Jam Buka Briefing Sore', 'time');
        }
        if ($request->filled('briefing_sore_selesai')) {
            Pengaturan::set('briefing_sore_selesai', $request->briefing_sore_selesai, 'Batas Tutup Briefing Sore', 'time');
        }

        return back()->with('success', 'Pengaturan jam kerja operasional & presensi berhasil diperbarui dan langsung diterapkan.');
    }
}
