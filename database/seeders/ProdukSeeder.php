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

        $coffee = Kategori::where(
            'nama_kategori', 'Coffee'
        )->firstOrFail();

        $nonCoffee = Kategori::where(
            'nama_kategori', 'Non Coffee'
        )->firstOrFail();

        $snack = Kategori::where(
            'nama_kategori', 'Snack'
        )->firstOrFail();


        // Data produk awal

        $produks = [

            [
                'kategori_id' => $coffee->id,
                'nama_produk' => 'Kopi Susu',
                'harga' => 25000,
                'stok' => 100,
                'stok_minimum' => 10,
            ],

            [
                'kategori_id' => $nonCoffee->id,
                'nama_produk' => 'Matcha Latte',
                'harga' => 30000,
                'stok' => 100,
                'stok_minimum' => 10,
            ],

            [
                'kategori_id' => $snack->id,
                'nama_produk' => 'Cookies Matcha',
                'harga' => 15000,
                'stok' => 100,
                'stok_minimum' => 10,
            ],

        ];


        // Menyimpan produk ke database

        foreach ($produks as $produk) {

            Produk::firstOrCreate(

                [
                    'nama_produk' => $produk['nama_produk'],
                ],

                $produk

            );

        }
    }
}