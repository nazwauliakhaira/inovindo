<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Pengguna bertipe Admin di database memiliki akses penuh tanpa mengubah active_role di session
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Untuk pengguna mahasiswa / peserta magang
        $allowedRoles = [];
        foreach ($roles as $r) {
            foreach (explode(',', $r) as $part) {
                $allowedRoles[] = trim($part);
            }
        }

        if (in_array($user->role, $allowedRoles) || in_array('mahasiswa', $allowedRoles) || in_array('peserta', $allowedRoles)) {
            return $next($request);
        }

        // Jika peserta mencoba membuka rute admin, alihkan ke dashboard mahasiswa
        return redirect()->route('mahasiswa.dashboard')->with('warning', 'Akses Dibatasi: Halaman ini hanya dapat diakses oleh Administrator.');
    }
}