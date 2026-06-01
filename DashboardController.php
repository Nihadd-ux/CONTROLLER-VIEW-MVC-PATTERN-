<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Anggota;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== STATISTIK BUKU =====
        $total_buku    = Buku::count();
        $buku_tersedia = Buku::tersedia()->count();
        $buku_habis    = Buku::where('stok', 0)->count();

        // ===== STATISTIK ANGGOTA =====
        $total_anggota    = Anggota::count();
        $anggota_aktif    = Anggota::aktif()->count();
        $anggota_nonaktif = Anggota::where('status', 'Nonaktif')->count();

        // ===== LIST 5 BUKU TERBARU =====
        $buku_terbaru = Buku::latest()->take(5)->get();

        // ===== LIST 5 ANGGOTA TERBARU =====
        $anggota_terbaru = Anggota::latest()->take(5)->get();

        return view('dashboard', compact(
            'total_buku',
            'buku_tersedia',
            'buku_habis',
            'total_anggota',
            'anggota_aktif',
            'anggota_nonaktif',
            'buku_terbaru',
            'anggota_terbaru'
        ));
    }
}
