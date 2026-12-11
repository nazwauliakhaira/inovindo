<?php

namespace App\Http\Controllers;

use App\Models\PesertaMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil mahasiswa
     */
    public function index()
    {
        $user = Auth::user();

        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        return view('mahasiswa.profil', compact('user', 'peserta'));
    }

    /**
     * Menyimpan perubahan profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->nama;
        $user->email = $request->email;
        $user->save();

        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        if (!$peserta) {
            $peserta = new PesertaMagang();
            $peserta->user_id = $user->id;
        }

        $fields = [
            'nama',
            'no_telp',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'agama',
            'alamat_rumah',
            'alamat_kos',
            'provinsi',
            'kota_kabupaten',
            'kecamatan',
            'kode_pos',
            'tahun_masuk',
            'nim',
            'program_studi',
            'institusi',
            'prodi',
            'tentang_saya',
            'portfolio',
            'facebook',
            'instagram',
            'linkedin',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $peserta->{$field} = $request->input($field);
            }
        }

        $peserta->save();

        return redirect()
            ->route('mahasiswa.profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Mengubah password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8',
            'password_baru_confirmation' => 'required|same:password_baru',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_baru_confirmation.same' => 'Konfirmasi password tidak sama.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->password = Hash::make($request->password_baru);
        $user->save();

        return redirect()
            ->route('mahasiswa.profil')
            ->with('success', 'Password berhasil diubah.');
    }
}