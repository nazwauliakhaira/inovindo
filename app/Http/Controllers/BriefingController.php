<?php

namespace App\Http\Controllers;

use App\Models\AbsensiBriefing;
use App\Models\Briefing;
use App\Models\PesertaMagang;
use App\Models\Ruangan;
use App\Models\Tugas;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BriefingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        $today = Carbon::today();
        $filterTanggal = $request->get('tanggal', $today->toDateString());

        // Mahasiswa: briefing pribadi hari ini
        $briefingPagiHariIni = AbsensiBriefing::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('jenis', 'pagi')
            ->first();

        $briefingSoreHariIni = AbsensiBriefing::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('jenis', 'sore')
            ->first();

        $riwayatPribadi = AbsensiBriefing::where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->paginate(10);

        // Admin / Mentor: rekap seluruh briefing
        $queryRekap = AbsensiBriefing::with(['user.pesertaMagang'])
            ->whereDate('tanggal', $filterTanggal);

        if ($request->filled('jenis') && $request->jenis !== 'semua') {
            $queryRekap->where('jenis', $request->jenis);
        }

        if ($request->filled('institusi') && $request->institusi !== 'semua') {
            $queryRekap->whereHas('user.pesertaMagang', function($q) use ($request) {
                $q->where('institusi', $request->institusi);
            });
        }

        $rekapBriefing = (clone $queryRekap)->orderByDesc('jam')->get();
        $rekapPagi = (clone $queryRekap)->where('jenis', 'pagi')->orderByDesc('jam')->get();
        $rekapSore = (clone $queryRekap)->where('jenis', 'sore')->orderByDesc('jam')->get();

        $institusis = PesertaMagang::whereNotNull('institusi')
                        ->where('institusi', '!=', '')
                        ->select('institusi')
                        ->distinct()
                        ->orderBy('institusi')
                        ->pluck('institusi');

        // Agenda briefing bersama
        $agendaBriefings = Briefing::with('ruangan')
            ->whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $ruangans = Ruangan::orderBy('nama_ruangan')->get();

        $now = Carbon::now('Asia/Jakarta');
        $jamSekarang = $now->format('H:i');

        $pagiMulai = $this->normalizeTime(Pengaturan::get('briefing_pagi_mulai', '09:00'), '09:00');
        $pagiSelesai = $this->normalizeTime(Pengaturan::get('briefing_pagi_selesai', '11:00'), '11:00');
        $soreMulai = $this->normalizeTime(Pengaturan::get('briefing_sore_mulai', '17:00'), '17:00');
        $soreSelesai = $this->normalizeTime(Pengaturan::get('briefing_sore_selesai', '19:00'), '19:00');

        // Pengecekan jam operasional Briefing Pagi & Sore (mendukung tutup 00:00 / lintas tengah malam)
        $pagiWindow = $this->evaluateTimeWindow($jamSekarang, $pagiMulai, $pagiSelesai, $request->has('demo_buka_pagi'));
        $isPagiOpen = $pagiWindow['isOpen'];
        $isPagiBelumBuka = $pagiWindow['isBelumBuka'];
        $isPagiSudahTutup = $pagiWindow['isSudahTutup'];

        $soreWindow = $this->evaluateTimeWindow($jamSekarang, $soreMulai, $soreSelesai, $request->has('demo_buka'));
        $isSoreOpen = $soreWindow['isOpen'];
        $isSoreBelumBuka = $soreWindow['isBelumBuka'];
        $isSoreSudahTutup = $soreWindow['isSudahTutup'];

        // Ambil daftar tugas aktif peserta untuk widget sinkronisasi progress ala Trello
        $ongoingTasks = Tugas::where('user_id', $user->id)
            ->whereIn('status', ['dikerjakan', 'diberikan', 'revisi'])
            ->orderByDesc('created_at')
            ->get();

        return view('Briefing.Index', compact(
            'isAdmin',
            'briefingPagiHariIni',
            'briefingSoreHariIni',
            'riwayatPribadi',
            'rekapBriefing',
            'rekapPagi',
            'rekapSore',
            'agendaBriefings',
            'ruangans',
            'institusis',
            'filterTanggal',
            'today',
            'isPagiOpen',
            'isPagiBelumBuka',
            'isPagiSudahTutup',
            'isSoreOpen',
            'isSoreBelumBuka',
            'isSoreSudahTutup',
            'jamSekarang',
            'pagiMulai',
            'pagiSelesai',
            'soreMulai',
            'soreSelesai',
            'ongoingTasks'
        ));
    }

    /**
     * Submit Briefing Pagi (Rencana & Target Kerja Hari Ini: 09:00 - 11:00 WIB)
     * Dilengkapi checkbox sinkronisasi tugas otomatis ke Manajemen Tugas (ala Trello)
     */
    public function storePagi(Request $request)
    {
        $now = Carbon::now('Asia/Jakarta');
        $jamSekarang = $now->format('H:i');
        $pagiMulai = $this->normalizeTime(Pengaturan::get('briefing_pagi_mulai', '09:00'), '09:00');
        $pagiSelesai = $this->normalizeTime(Pengaturan::get('briefing_pagi_selesai', '11:00'), '11:00');

        $pagiWindow = $this->evaluateTimeWindow($jamSekarang, $pagiMulai, $pagiSelesai, $request->has('demo_buka_pagi'));

        // Validasi Waktu sesuai pengaturan jam briefing pagi
        if (!$pagiWindow['isOpen']) {
            if ($pagiWindow['isBelumBuka']) {
                return back()->with('warning', "🔒 Form Briefing Pagi belum dibuka. Pengisian rencana kerja baru dapat dilakukan pada pukul {$pagiMulai} s/d {$pagiSelesai} WIB.");
            } else {
                return back()->with('warning', "🔒 Batas waktu pengisian Briefing Pagi ({$pagiMulai} s/d {$pagiSelesai} WIB) telah ditutup. Anda tidak dapat mengisi briefing pagi lagi untuk hari ini.");
            }
        }

        $data = $request->validate([
            'rencana_kerja' => 'required|string|min:5',
            'catatan' => 'nullable|string',
            'sync_tugas' => 'nullable|boolean',
            'checklist_tasks' => 'nullable|array',
            'selesaikan_tugas_ids' => 'nullable|array',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        $syncTugas = $request->has('sync_tugas');
        $checklistTasks = $request->input('checklist_tasks', []);

        $absensi = AbsensiBriefing::updateOrCreate(
            [
                'user_id' => $user->id,
                'tanggal' => $today->toDateString(),
                'jenis' => 'pagi',
            ],
            [
                'jam' => now()->toTimeString(),
                'status' => 'selesai',
                'rencana_kerja' => $data['rencana_kerja'],
                'catatan' => $data['catatan'] ?? null,
                'sync_tugas' => $syncTugas,
                'checklist_tasks' => !empty($checklistTasks) ? json_encode($checklistTasks, JSON_UNESCAPED_UNICODE) : null,
            ]
        );

        // FITUR OTOMATIS: Sinkronisasi ke Manajemen Tugas (ala Trello)
        $tugasCreatedCount = 0;
        if ($syncTugas) {
            // Jika ada checklist tugas terperinci yang dimasukkan
            if (!empty($checklistTasks)) {
                foreach ($checklistTasks as $taskItem) {
                    $taskTitle = trim($taskItem);
                    if (!empty($taskTitle)) {
                        Tugas::create([
                            'user_id' => $user->id,
                            'tipe_pengajuan' => 'mandiri',
                            'judul_tugas' => $taskTitle,
                            'deskripsi' => "Target kerja harian dari Briefing Pagi (" . $today->translatedFormat('d M Y') . "). Fokus: " . Str::limit($data['rencana_kerja'], 150),
                            'deadline' => $today->copy()->setTime(17, 0, 0),
                            'status' => 'dikerjakan',
                        ]);
                        $tugasCreatedCount++;
                    }
                }
            } else {
                // Buat 1 task card dari rencana kerja utama
                Tugas::create([
                    'user_id' => $user->id,
                    'tipe_pengajuan' => 'mandiri',
                    'judul_tugas' => Str::limit($data['rencana_kerja'], 80),
                    'deskripsi' => $data['rencana_kerja'],
                    'deadline' => $today->copy()->setTime(17, 0, 0),
                    'status' => 'dikerjakan',
                ]);
                $tugasCreatedCount++;
            }
        }

        // Jika peserta mencentang tugas lama yang sedang dikerjakan sebagai selesai
        $selesaiIds = $request->input('selesaikan_tugas_ids', []);
        if (!empty($selesaiIds)) {
            Tugas::where('user_id', $user->id)->whereIn('id', $selesaiIds)->update([
                'status' => 'menunggu_review',
                'dikumpulkan_at' => now(),
            ]);
        }

        $syncMsg = $tugasCreatedCount > 0 
            ? " dan {$tugasCreatedCount} target otomatis dimasukkan ke Board Manajemen Tugas!" 
            : "!";

        return back()->with('success', 'Briefing pagi berhasil dikirim' . $syncMsg . ' Selamat beraktivitas dan raih target hari ini!');
    }

    /**
     * Submit Briefing Sore (Laporan Hasil Kerja & Kendala)
     */
    public function storeSore(Request $request)
    {
        $now = Carbon::now('Asia/Jakarta');
        $jamSekarang = $now->format('H:i');
        $soreMulai = $this->normalizeTime(Pengaturan::get('briefing_sore_mulai', '17:00'), '17:00');
        $soreSelesai = $this->normalizeTime(Pengaturan::get('briefing_sore_selesai', '19:00'), '19:00');

        $soreWindow = $this->evaluateTimeWindow($jamSekarang, $soreMulai, $soreSelesai, $request->has('demo_buka'));

        if (!$soreWindow['isOpen']) {
            if ($soreWindow['isBelumBuka']) {
                return back()->with('warning', "🔒 Form Briefing Sore belum dibuka. Pelaporan kerja sore baru dapat dilakukan pada pukul {$soreMulai} s/d {$soreSelesai} WIB.");
            } else {
                return back()->with('warning', "🔒 Batas waktu pengisian Briefing Sore ({$soreMulai} s/d {$soreSelesai} WIB) untuk hari ini telah berakhir.");
            }
        }

        $data = $request->validate([
            'rencana_kerja' => 'required|string|min:10', // ringkasan hasil kerja
            'kendala' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        AbsensiBriefing::updateOrCreate(
            [
                'user_id' => $user->id,
                'tanggal' => $today->toDateString(),
                'jenis' => 'sore',
            ],
            [
                'jam' => now()->toTimeString(),
                'status' => 'selesai',
                'rencana_kerja' => $data['rencana_kerja'],
                'kendala' => $data['kendala'] ?? null,
                'catatan' => $data['catatan'] ?? null,
            ]
        );

        return back()->with('success', 'Briefing sore berhasil dikirim. Laporan kerja Anda telah tercatat untuk evaluasi mentor.');
    }

    /**
     * Mentor / Admin memberikan umpan balik (Mentor cukup memberikan feedback saja)
     */
    public function review(Request $request, AbsensiBriefing $briefing)
    {
        $data = $request->validate([
            'catatan_mentor' => 'required|string|min:3|max:1000',
            'nilai_review' => 'nullable|integer|min:0|max:100',
        ], [
            'catatan_mentor.required' => 'Umpan balik / feedback mentor wajib diisi.',
        ]);

        $briefing->update([
            'catatan_mentor' => $data['catatan_mentor'],
            'nilai_review' => $data['nilai_review'] ?? 95,
        ]);

        return back()->with('success', 'Umpan balik mentor berhasil disimpan dan dikirimkan ke peserta magang.');
    }

    /**
     * Admin membuat agenda briefing bersama
     */
    public function storeAgenda(Request $request)
    {
        $data = $request->validate([
            'topik' => 'required|string|max:255',
            'jenis' => 'required|in:pagi,sore',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'pemateri' => 'required|string|max:255',
            'ruangan_id' => 'required|exists:ruangans,id',
        ]);

        Briefing::create($data);

        return back()->with('success', 'Agenda briefing bersama berhasil dijadwalkan.');
    }

    /**
     * Normalisasi string waktu ke format HH:MM (24 jam).
     */
    private function normalizeTime(?string $time, string $fallback): string
    {
        $value = trim((string) $time);
        if (preg_match('/^(\d{1,2}):(\d{2})/', $value, $matches)) {
            return sprintf('%02d:%02d', (int) $matches[1], (int) $matches[2]);
        }

        return $fallback;
    }

    /**
     * Evaluasi apakah waktu saat ini berada dalam rentang buka-tutup (termasuk tutup 00:00 atau lintas tengah malam).
     */
    private function evaluateTimeWindow(string $now, string $start, string $end, bool $forceOpen = false): array
    {
        $toMinutes = function (string $hhmm): int {
            [$h, $m] = array_map('intval', explode(':', $hhmm));
            return ($h * 60) + $m;
        };

        $nowMin = $toMinutes($now);
        $startMin = $toMinutes($start);
        $endMin = $toMinutes($end);

        // Jika jam tutup diisi 00:00 (tengah malam akhir hari), perlakukan sebagai 24:00 (1440 menit)
        if ($endMin === 0 && $startMin > 0) {
            $endMin = 1440;
        }

        if ($startMin <= $endMin) {
            $inRange = ($nowMin >= $startMin && $nowMin <= $endMin);
            $isOpen = $inRange || $forceOpen;
            return [
                'isOpen' => $isOpen,
                'isBelumBuka' => !$isOpen && ($nowMin < $startMin),
                'isSudahTutup' => !$isOpen && ($nowMin > $endMin),
            ];
        }

        // Rentang lintas tengah malam (misal 22:00 s/d 06:00)
        $inRange = ($nowMin >= $startMin || $nowMin <= $endMin);
        $isOpen = $inRange || $forceOpen;

        return [
            'isOpen' => $isOpen,
            'isBelumBuka' => !$isOpen,
            'isSudahTutup' => false,
        ];
    }
}
