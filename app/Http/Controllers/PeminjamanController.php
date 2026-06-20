<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with('barang')->where('user_id', Auth::id());

        if ($request->has('status') && $request->status != 'Semua' && $request->status != '') {
            $query->where('status', strtolower($request->status));
        }

        $peminjamans = $query->orderBy('created_at', 'desc')->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('status', 'tersedia')->where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tgl_pinjam' => 'required|date|after_or_equal:today',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'keperluan' => 'required|string',
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'barang_id' => $request->barang_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'keperluan' => $request->keperluan,
            'status' => 'pending',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Permohonan peminjaman berhasil diajukan.');
    }
}
