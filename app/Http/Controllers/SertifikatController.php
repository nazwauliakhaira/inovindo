<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SertifikatController extends Controller
{
    // ADMIN METHODS

    public function adminIndex()
    {
        $sertifikats = Sertifikat::with('user.pesertaMagang')->orderByDesc('created_at')->get();
        $users = User::where('role', 'mahasiswa')->with('pesertaMagang')->orderBy('name')->get();
        return view('Admin.Sertifikat.index', compact('sertifikats', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nomor_sertifikat' => 'required|string|max:255',
            'file_pdf' => 'required|url',
            'tanggal_terbit' => 'required|date',
        ]);

        Sertifikat::create([
            'user_id' => $request->user_id,
            'nomor_sertifikat' => $request->nomor_sertifikat,
            'file_pdf' => $request->file_pdf,
            'tanggal_terbit' => $request->tanggal_terbit,
        ]);

        return back()->with('success', 'Sertifikat berhasil diterbitkan.');
    }

    public function destroy(Sertifikat $sertifikat)
    {
        $sertifikat->delete();
        return back()->with('success', 'Sertifikat berhasil dihapus.');
    }

    // MAHASISWA METHODS

    public function mahasiswaIndex()
    {
        $user = Auth::user();
        $sertifikats = Sertifikat::where('user_id', $user->id)->orderByDesc('created_at')->get();

        return view('Mahasiswa.sertifikat', compact('sertifikats'));
    }
}

