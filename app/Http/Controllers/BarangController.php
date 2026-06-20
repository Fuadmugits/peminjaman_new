<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Barang;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori') && $request->kategori != 'Semua' && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        $barangs = $query->paginate(8);

        return view('barang.index', compact('barangs'));
    }
}
