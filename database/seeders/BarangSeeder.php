<?php

namespace Database\Seeders;

use App\Models\M_Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_barang' => 'Kopi Arabika', 'kategori' => 'Kopi', 'stok' => 50, 'satuan' => 'kg', 'harga' => 120000],
            ['nama_barang' => 'Kopi Robusta', 'kategori' => 'Kopi', 'stok' => 80, 'satuan' => 'kg', 'harga' => 85000],
            ['nama_barang' => 'Kopi Luwak', 'kategori' => 'Kopi', 'stok' => 10, 'satuan' => 'kg', 'harga' => 500000],
            ['nama_barang' => 'Teh Hijau', 'kategori' => 'Teh', 'stok' => 60, 'satuan' => 'kg', 'harga' => 75000],
            ['nama_barang' => 'Teh Hitam', 'kategori' => 'Teh', 'stok' => 45, 'satuan' => 'kg', 'harga' => 65000],
            ['nama_barang' => 'Teh Melati', 'kategori' => 'Teh', 'stok' => 30, 'satuan' => 'kg', 'harga' => 80000],
        ];

        foreach ($items as $item) {
            M_Barang::firstOrCreate(['nama_barang' => $item['nama_barang']], $item);
        }
    }
}
