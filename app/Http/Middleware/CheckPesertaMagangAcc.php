<?php

namespace App\Http\Middleware;

use App\Models\PesertaMagang;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPesertaMagangAcc
{
    /**
     * Memastikan peserta magang telah disetujui (ACC) oleh Admin/HRD sebelum dapat mengakses fitur utama platform.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && in_array($user->role, ['peserta', 'mahasiswa'])) {
            $peserta = PesertaMagang::where('user_id', $user->id)->first();

            // Status disetujui (ACC) jika status_pengajuan === 'Diterima' atau (status === 'aktif' && !status_pengajuan)
            $isApproved = $peserta && (
                $peserta->status_pengajuan === 'Diterima' ||
                ($peserta->status === 'aktif' && ($peserta->status_pengajuan === null || $peserta->status_pengajuan === 'Diterima'))
            );

            if (!$isApproved) {
                // Route yang SELALU diizinkan dibuka walaupun belum di-ACC oleh Admin/HRD
                $allowedRoutes = [
                    'mahasiswa.permintaan',
                    'mahasiswa.permintaan.store',
                    'mahasiswa.profil',
                    'mahasiswa.profil.update',
                    'mahasiswa.profil.updateInstitusi',
                    'mahasiswa.profil.updateFoto',
                    'mahasiswa.profil.updatePassword',
                    'mahasiswa.tata-tertib',
                    'logout',
                ];

                $currentRoute = $request->route() ? $request->route()->getName() : null;

                if (!in_array($currentRoute, $allowedRoutes)) {
                    $statusPengajuan = $peserta->status_pengajuan ?? 'Belum Lengkap';

                    $msg = match($statusPengajuan) {
                        'Diproses' => '🔒 Akses Fitur Terkunci: Permohonan magang Anda sedang dalam proses verifikasi & peninjauan oleh HRD PT Inovindo. Harap tunggu persetujuan (ACC) dari HRD untuk membuka fitur utama.',
                        'Ditolak' => '🔴 Pengajuan Ditolak: Permohonan magang Anda belum disetujui oleh HRD. Silakan hubungi admin atau perbarui berkas pendaftaran Anda di bawah ini.',
                        default => '🔒 Akses Fitur Terkunci: Anda belum menyelesaikan pengajuan & unggah berkas pendaftaran magang. Harap lengkapi berkas Anda di bawah ini dan tunggu persetujuan (ACC) dari HRD Inovindo.'
                    };

                    return redirect()->route('mahasiswa.permintaan')->with('warning', $msg);
                }
            }
        }

        return $next($request);
    }
}

