<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function attendanceCsv(Request $request)
    {
        $query = Absensi::with(['peserta', 'ruangan']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } elseif ($request->filled('bulan') && $request->bulan !== 'all') {
            $tahun = $request->input('tahun', date('Y'));
            $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', (int)$request->bulan);
        }

        if ($request->filled('ruangan_id')) {
            $query->where('ruangan_id', $request->ruangan_id);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('peserta', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('institusi', 'like', "%{$search}%");
            });
        }

        $rows = $query->orderByDesc('tanggal')->orderByDesc('jam_masuk')->get();

        $prefix = $request->filled('bulan') ? 'bulan-' . $request->bulan . '-' : '';
        $filename = 'laporan-presensi-inovindo-' . $prefix . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            // BOM untuk UTF-8 Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'ID',
                'Tanggal',
                'Nama Peserta',
                'Institusi / Kampus',
                'Ruangan / Lokasi',
                'Jam Masuk',
                'Jam Keluar',
                'Status',
                'Latitude',
                'Longitude',
                'Jarak (Meter)',
                'Keterangan Radius',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->id,
                    $row->tanggal ? $row->tanggal->format('Y-m-d') : '-',
                    $row->peserta->nama ?? '-',
                    $row->peserta->institusi ?? '-',
                    $row->ruangan->nama_ruangan ?? $row->lokasi ?? '-',
                    $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '-',
                    $row->jam_keluar ? substr($row->jam_keluar, 0, 5) : '-',
                    ucfirst($row->status),
                    $row->latitude ?? '-',
                    $row->longitude ?? '-',
                    $row->jarak_meter ? round($row->jarak_meter) . ' m' : '-',
                    $row->keterangan ?? '-',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}