<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    // ADMIN METHODS

    public function adminIndex()
    {
        $tagihans = Tagihan::with('user.pesertaMagang')->orderByDesc('created_at')->get();
        $users = User::where('role', 'mahasiswa')->with('pesertaMagang')->get();
        return view('Admin.Pembayaran.index', compact('tagihans', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_tagihan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'tanggal_jatuh_tempo' => 'nullable|date'
        ]);

        Tagihan::create([
            'user_id' => $request->user_id,
            'nama_tagihan' => $request->nama_tagihan,
            'nominal' => $request->nominal,
            'status' => 'menunggu',
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo
        ]);

        return back()->with('success', 'Tagihan berhasil dibuat.');
    }

    public function markAsPaid(Tagihan $tagihan)
    {
        $tagihan->update(['status' => 'lunas']);
        return back()->with('success', 'Tagihan berhasil ditandai lunas.');
    }

    // MAHASISWA METHODS

    public function mahasiswaIndex()
    {
        $user = Auth::user();
        $tagihans = Tagihan::where('user_id', $user->id)->orderByDesc('created_at')->get();
        
        $totalTagihan = $tagihans->where('status', 'menunggu')->sum('nominal');

        return view('Mahasiswa.pembayaran', compact('tagihans', 'totalTagihan'));
    }
}
