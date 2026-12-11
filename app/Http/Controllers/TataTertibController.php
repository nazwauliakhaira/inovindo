<?php

namespace App\Http\Controllers;

use App\Models\TataTertib;
use Illuminate\Http\Request;

class TataTertibController extends Controller
{
    /**
     * Tampilan Manajemen Tata Tertib di Admin Panel
     */
    public function index()
    {
        $rules = TataTertib::orderBy('urutan')->orderBy('id')->get();
        $totalRules = $rules->count();
        $totalAktif = $rules->where('is_aktif', true)->count();

        return view('Admin.TataTertib.index', compact('rules', 'totalRules', 'totalAktif'));
    }

    /**
     * Alias adminIndex untuk kompatibilitas jika dipanggil langsung
     */
    public function adminIndex()
    {
        return $this->index();
    }

    /**
     * Tampilan Tata Tertib untuk Mahasiswa / Peserta Magang
     */
    public function mahasiswaIndex()
    {
        $rules = TataTertib::where('is_aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('Mahasiswa.tata-tertib', compact('rules'));
    }

    /**
     * Simpan Tata Tertib Baru oleh Admin
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'icon' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string|max:1000',
            'poin_poin' => 'required|string',
            'urutan' => 'nullable|integer|min:0',
            'is_aktif' => 'nullable',
        ]);

        $maxUrutan = TataTertib::max('urutan') ?? 0;

        TataTertib::create([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'icon' => $data['icon'] ?: '📋',
            'deskripsi' => $data['deskripsi'] ?? null,
            'poin_poin' => $data['poin_poin'],
            'urutan' => !empty($data['urutan']) ? $data['urutan'] : ($maxUrutan + 1),
            'is_aktif' => $request->has('is_aktif') ? true : false,
        ]);

        return back()->with('success', 'Tata tertib baru berhasil ditambahkan dan langsung tampil di portal peserta magang.');
    }

    /**
     * Perbarui Tata Tertib oleh Admin
     */
    public function update(Request $request, $id)
    {
        $tataTertib = TataTertib::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'icon' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string|max:1000',
            'poin_poin' => 'required|string',
            'urutan' => 'nullable|integer|min:0',
            'is_aktif' => 'nullable',
        ]);

        $tataTertib->update([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'icon' => $data['icon'] ?: '📋',
            'deskripsi' => $data['deskripsi'] ?? null,
            'poin_poin' => $data['poin_poin'],
            'urutan' => !empty($data['urutan']) ? $data['urutan'] : $tataTertib->urutan,
            'is_aktif' => $request->has('is_aktif') ? true : false,
        ]);

        return back()->with('success', 'Tata tertib berhasil diperbarui dan langsung disinkronkan ke seluruh peserta magang.');
    }

    /**
     * Hapus Tata Tertib oleh Admin
     */
    public function destroy($id)
    {
        $tataTertib = TataTertib::findOrFail($id);
        $tataTertib->delete();

        return back()->with('success', 'Tata tertib berhasil dihapus dari sistem.');
    }
}
