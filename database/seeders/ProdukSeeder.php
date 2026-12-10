<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil kategori
        $coffee = Kategori::where('nama', 'Coffee')
            ->firstOrFail();

        $nonCoffee = Kategori::where('nama', 'Non Coffee')
            ->firstOrFail();

        $snack = Kategori::where('nama', 'Snack')
            ->firstOrFail();

        // Data produk awal
        $produks = [
            [
                'kode' => 'PRD001',
                'kategori_id' => $coffee->id,
                'nama' => 'Kopi Susu',
                'harga' => 25000,
                'stok' => 100,
                'stok_minimum' => 10,
            ],
            [
                'kode' => 'PRD002',
                'kategori_id' => $nonCoffee->id,
                'nama' => 'Matcha Latte',
                'harga' => 30000,
                'stok' => 100,
                'stok_minimum' => 10,
            ],
            [
                'kode' => 'PRD003',
                'kategori_id' => $snack->id,
                'nama' => 'Cookies Matcha',
                'harga' => 15000,
                'stok' => 100,
                'stok_minimum' => 10,
            ],
        ];

        // Menyimpan produk ke database
        foreach ($produks as $produk) {
            Produk::firstOrCreate(
                ['kode' => $produk['kode']],
                $produk
            );
        }
    }
}