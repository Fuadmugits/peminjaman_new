<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user utama
        $user = User::create([
            'name' => 'Japar',
            'email' => 'japar@example.com',
            'password' => bcrypt('password'), // password hashing
        ]);

        // Jalankan BarangSeeder
        $this->call(BarangSeeder::class);

        // Buat data transaksi peminjaman awal
        \App\Models\Peminjaman::create([
            'user_id' => $user->id,
            'barang_id' => 1, // MacBook Pro M2
            'tgl_pinjam' => '2026-06-20',
            'tgl_kembali' => '2026-06-27',
            'keperluan' => 'Pembuatan program Laravel dan Frontend Design',
            'status' => 'disetujui',
        ]);

        \App\Models\Peminjaman::create([
            'user_id' => $user->id,
            'barang_id' => 2, // Sony Alpha (habis)
            'tgl_pinjam' => '2026-06-15',
            'tgl_kembali' => '2026-06-18',
            'keperluan' => 'Kebutuhan dokumentasi video marketing',
            'status' => 'ditolak',
            'alasan_penolakan' => 'Stok barang habis dipinjam untuk tim marketing',
        ]);

        \App\Models\Peminjaman::create([
            'user_id' => $user->id,
            'barang_id' => 3, // Proyektor Epson
            'tgl_pinjam' => '2026-06-10',
            'tgl_kembali' => '2026-06-11',
            'keperluan' => 'Rapat koordinasi magang',
            'status' => 'dikembalikan',
        ]);
    }
}
