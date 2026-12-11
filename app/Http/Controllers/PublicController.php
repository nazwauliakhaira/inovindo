<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $beritas = Berita::published()
            ->orderBy('tanggal_terbit', 'desc')
            ->limit(3)
            ->get();

        return view('public.home', compact('beritas'));
    }

    public function berita(string $slug)
    {
        $berita = Berita::published()->where('slug', $slug)->firstOrFail();

        $lainnya = Berita::published()
            ->where('id', '!=', $berita->id)
            ->orderBy('tanggal_terbit', 'desc')
            ->limit(3)
            ->get();

        return view('public.berita-detail', compact('berita', 'lainnya'));
    }
}
