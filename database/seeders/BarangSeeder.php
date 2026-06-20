<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Barang::create([
            'nama' => 'MacBook Pro M2 14"',
            'kategori' => 'Elektronik',
            'deskripsi' => 'Apple M2 Chip, 16GB Unified Memory, 512GB SSD. Cocok untuk programming berat dan desain grafis.',
            'stok' => 5,
            'status' => 'tersedia',
        ]);

        \App\Models\Barang::create([
            'nama' => 'Sony Alpha A7 Mark III',
            'kategori' => 'Kamera',
            'deskripsi' => 'Kamera Mirrorless Full-Frame dengan Lensa Kit 28-70mm. Sangat prima untuk foto studio dan video.',
            'stok' => 1,
            'status' => 'habis', // Diisi habis untuk mencocokkan status 'Sedang Dipinjam'
        ]);

        \App\Models\Barang::create([
            'nama' => 'Proyektor Epson X500',
            'kategori' => 'Elektronik',
            'deskripsi' => 'Proyektor resolusi tinggi dengan HDMI dan Wireless connection. Ideal untuk rapat tim besar.',
            'stok' => 2,
            'status' => 'tersedia',
        ]);

        \App\Models\Barang::create([
            'nama' => 'Sepeda Listrik Xiaomi',
            'kategori' => 'Kendaraan',
            'deskripsi' => 'Sepeda listrik lipat untuk operasional cepat dalam kawasan kantor atau kampus.',
            'stok' => 3,
            'status' => 'tersedia',
        ]);
    }
}
