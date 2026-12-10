<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $dataKategori = [
                'Beverages' => [
                    'Coffee',
                    'Matcha',
                    'Non Coffee',
                ],

                'Pastry' => [
                    'Cookies',
                    'Croissant',
                    'Cheesecake',
                ],

                'Food' => [
                    'Rice Bowl',
                    'Pasta',
                    'Snack',
                ],
            ];

            foreach ($dataKategori as $namaUtama => $subkategoris) {

                $kategoriUtama = Kategori::updateOrCreate(
                    ['nama' => $namaUtama],
                    ['parent_id' => null]
                );

                foreach ($subkategoris as $namaSubkategori) {

                    Kategori::updateOrCreate(
                        ['nama' => $namaSubkategori],
                        ['parent_id' => $kategoriUtama->id]
                    );

                }
            }

        });
    }
}