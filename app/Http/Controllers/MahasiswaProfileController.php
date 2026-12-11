<?php

namespace App\Http\Controllers;

use App\Models\PesertaMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MahasiswaProfileController extends Controller
{
    /**
     * Menampilkan halaman profil mahasiswa
     */
    public function index()
    {
        $user = Auth::user();

        $peserta = PesertaMagang::where('user_id', $user->id)->first();

        /*
        |--------------------------------------------------------------------------
        | Jika data peserta belum ditemukan
        |--------------------------------------------------------------------------
        */

        if (!$peserta) {
            $peserta = new PesertaMagang();

            $peserta->user_id = $user->id;
            $peserta->nama = $user->name ?? '';
            $peserta->email = $user->email ?? '';
        }

        /*
        |--------------------------------------------------------------------------
        | Kelengkapan profil
        |--------------------------------------------------------------------------
        */

        $fotoLengkap = !empty($peserta->foto);

        $biodataLengkap =
            !empty($peserta->nama) &&
            !empty($peserta->no_telp) &&
            !empty($peserta->jenis_kelamin) &&
            !empty($peserta->tempat_lahir) &&
            !empty($peserta->tanggal_lahir) &&
            !empty($peserta->agama) &&
            !empty($peserta->alamat_rumah) &&
            !empty($peserta->provinsi) &&
            !empty($peserta->kota_kabupaten) &&
            !empty($peserta->kecamatan) &&
            !empty($peserta->kode_pos);

        $institusiLengkap =
            !empty($peserta->tahun_masuk) &&
            !empty($peserta->nisn_nim_nip);

        $jumlahLengkap = 0;

        if ($fotoLengkap) {
            $jumlahLengkap++;
        }

        if ($biodataLengkap) {
            $jumlahLengkap++;
        }

        if ($institusiLengkap) {
            $jumlahLengkap++;
        }

        $persentase = round(($jumlahLengkap / 3) * 100);

        $kelengkapan = [
            'foto' => [
                'label' => 'Foto Profil',
                'done' => $fotoLengkap,
            ],

            'biodata' => [
                'label' => 'Biodata',
                'done' => $biodataLengkap,
            ],

            'institusi' => [
                'label' => 'Institusi',
                'done' => $institusiLengkap,
            ],
        ];

        return view('mahasiswa.profil', compact(
            'peserta',
            'persentase',
            'kelengkapan'
        ));
    }


    /**
     * Update biodata
     */
    public function updateBiodata(Request $request)
    {
        $user = Auth::user();

        $peserta = PesertaMagang::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama' => $user->name,
                'email' => $user->email,
            ]
        );

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'no_telp' => 'nullable|string|max:50',
            'jenis_kelamin' => 'nullable|string|max:30',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string|max:50',
            'alamat_rumah' => 'nullable|string',
            'alamat_kos' => 'nullable|string',
            'provinsi' => 'nullable|string|max:100',
            'kota_kabupaten' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:20',
            'nim' => 'nullable|string|max:100',
            'institusi' => 'nullable|string|max:255',
            'jurusan' => 'nullable|string|max:255',
            'jurusan_custom' => 'nullable|string|max:255',
            'program' => 'nullable|string|max:255',
            'tahun_masuk' => 'nullable|integer',
            'profesi' => 'nullable|string|max:255',
            'tentang_saya' => 'nullable|string',
            'cv_portfolio' => 'nullable|string|max:1000',
            'facebook' => 'nullable|string|max:1000',
            'instagram' => 'nullable|string|max:1000',
        ]);

        if ($request->has('nama')) {
            $peserta->nama = $validated['nama'];
            $user->name = $validated['nama'];
            $user->save();
        }

        if ($request->has('no_telp')) {
            $peserta->no_hp = $validated['no_telp'];
            $peserta->no_telp = $validated['no_telp'];
        }

        if ($request->has('jenis_kelamin')) {
            $peserta->jenis_kelamin = $validated['jenis_kelamin'];
        }

        if ($request->has('tempat_lahir')) {
            $peserta->tempat_lahir = $validated['tempat_lahir'];
        }

        if ($request->has('tanggal_lahir')) {
            $peserta->tanggal_lahir = $validated['tanggal_lahir'];
        }

        if ($request->has('agama')) {
            $peserta->agama = $validated['agama'];
        }

        if ($request->has('alamat_rumah')) {
            $peserta->alamat = $validated['alamat_rumah'];
            $peserta->alamat_rumah = $validated['alamat_rumah'];
        }

        if ($request->has('alamat_kos')) {
            $peserta->alamat_kos = $validated['alamat_kos'];
        }

        if ($request->has('provinsi') || $request->has('provinsi_custom')) {
            $provVal = !empty($request->provinsi_custom) ? $request->provinsi_custom : ($validated['provinsi'] ?? null);
            $peserta->provinsi = $provVal;
        }

        if ($request->has('kota_kabupaten') || $request->has('kota_kabupaten_custom')) {
            $kotaVal = !empty($request->kota_kabupaten_custom) ? $request->kota_kabupaten_custom : ($validated['kota_kabupaten'] ?? null);
            $peserta->kota = $kotaVal;
            $peserta->kota_kabupaten = $kotaVal;
        }

        if ($request->has('kecamatan') || $request->has('kecamatan_custom')) {
            $kecVal = !empty($request->kecamatan_custom) ? $request->kecamatan_custom : ($validated['kecamatan'] ?? null);
            $peserta->kecamatan = $kecVal;
        }

        if ($request->has('kode_pos')) {
            $peserta->kode_pos = $validated['kode_pos'];
        }

        if ($request->has('nim')) {
            $peserta->nim = $validated['nim'];
            $peserta->nisn_nim_nip = $validated['nim'];
        }

        if ($request->has('institusi')) {
            $peserta->institusi = $validated['institusi'];
            $peserta->universitas = $validated['institusi'];
        }

        if ($request->has('jurusan') || $request->has('jurusan_custom')) {
            $jurVal = $request->input('jurusan');
            if ($jurVal === 'Lainnya') {
                $jurVal = $request->input('jurusan_custom');
            }
            if ($jurVal !== null) {
                $peserta->jurusan = $jurVal;
            }
        }

        if ($request->has('program')) {
            $peserta->program = $validated['program'];
        }

        if ($request->has('tahun_masuk')) {
            $peserta->tahun_masuk = $validated['tahun_masuk'];
        }

        if ($request->has('profesi')) {
            $peserta->profesi = $validated['profesi'];
        }

        if ($request->has('tentang_saya')) {
            $peserta->tentang_saya = $validated['tentang_saya'];
        }

        if ($request->has('cv_portfolio')) {
            $peserta->link_cv = $validated['cv_portfolio'];
            $peserta->portfolio = $validated['cv_portfolio'];
        }

        if ($request->has('facebook')) {
            $peserta->facebook = $validated['facebook'];
        }

        if ($request->has('instagram')) {
            $peserta->instagram = $validated['instagram'];
        }

        $peserta->save();

        return redirect()
            ->route('mahasiswa.profil')
            ->with('success', 'Data profil berhasil diperbarui!');
    }


    /**
     * Update institusi
     */
    public function updateInstitusi(Request $request)
    {
        $user = Auth::user();

        $peserta = PesertaMagang::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama' => $user->name,
                'email' => $user->email,
            ]
        );

        $request->validate([
            'tahun_masuk' => 'required|integer|min:1900|max:2100',
            'nisn_nim_nip' => 'required|string|max:100',
        ]);

        $peserta->tahun_masuk = $request->tahun_masuk;
        $peserta->nisn_nim_nip = $request->nisn_nim_nip;

        $peserta->save();

        return redirect()
            ->route('mahasiswa.profil')
            ->with('success', 'Data institusi berhasil diperbarui!');
    }


    /**
     * Update foto profil
     */
    public function updateFoto(Request $request)
    {
        $user = Auth::user();

        $peserta = PesertaMagang::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama' => $user->name,
                'email' => $user->email,
            ]
        );

        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Simpan langsung ke folder public/uploads/profile
            $destinationPath = public_path('uploads/profile');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Hapus foto lama jika ada
            if (!empty($peserta->foto) && file_exists(public_path($peserta->foto))) {
                @unlink(public_path($peserta->foto));
            }

            $file->move($destinationPath, $filename);

            $peserta->foto = 'uploads/profile/' . $filename;
            $peserta->save();
        }

        return redirect()
            ->route('mahasiswa.profil')
            ->with('success', 'Foto profil berhasil diperbarui!');
    }


    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6',
            'password_baru_confirmation' => 'required|same:password_baru',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.'
            ]);
        }

        $user->password = Hash::make(
            $request->password_baru
        );

        $user->save();

        return redirect()
            ->route('mahasiswa.profil')
            ->with('success', 'Password berhasil diperbarui!');
    }
}