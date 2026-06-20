<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Barang;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::sum('stok');
        $sedangDipinjam = Peminjaman::where('status', 'disetujui')->count();
        $tersedia = Barang::where('status', 'tersedia')->sum('stok');
        $pending = Peminjaman::where('status', 'pending')->count();
        
        $aktivitasTerbaru = Peminjaman::with(['user', 'barang'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('totalBarang', 'sedangDipinjam', 'tersedia', 'pending', 'aktivitasTerbaru'));
    }
}
