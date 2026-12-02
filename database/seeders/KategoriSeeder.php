<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            'Coffee',
            'Non Coffee',
            'Snack',
        ];

        foreach ($kategoris as $namaKategori) {

            Kategori::firstOrCreate([
                'nama_kategori' => $namaKategori,
            ]);

        }
    }
}