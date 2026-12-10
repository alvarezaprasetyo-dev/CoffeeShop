<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $kategori = [];

            $namaKategori = [
                'Coffee',
                'Matcha',
                'Non Coffee',
                'Cookies',
                'Croissant',
                'Cheesecake',
                'Rice Bowl',
                'Pasta',
                'Snack',
            ];

            foreach ($namaKategori as $nama) {
                $kategori[$nama] = Kategori::where('nama', $nama)
                    ->firstOrFail()
                    ->id;
            }

            $produks = [
                ['M001', 'Matcha Latte', 75000, 20, 10, 'Matcha'],
                ['CF001', 'Caramel Machiatto', 35000, 3, 10, 'Coffee'],
                ['C0003', 'Cookies Matcha', 500, 8, 3, 'Cookies'],
                ['CF002', 'Dirty Latte', 20000, 15, 10, 'Coffee'],
                ['NC001', 'Taro Latte', 30000, 15, 10, 'Non Coffee'],
                ['CF003', 'Americano', 20000, 19, 10, 'Coffee'],
                ['M002', 'Ube Matcha Latte', 60000, 25, 10, 'Matcha'],
                ['M003', 'Cornmilk Matcha', 60000, 25, 10, 'Matcha'],
                ['NC002', 'Dark Chocolate', 35000, 30, 10, 'Non Coffee'],
                ['NC003', 'Es Batu', 5000, 40, 10, 'Non Coffee'],
                ['C0001', 'Cookies Chocolate', 25000, 20, 7, 'Cookies'],
                ['C0002', 'Cookies Redvelvet', 30000, 30, 7, 'Cookies'],
                ['CR0001', 'Croissant Strawberry', 30000, 30, 7, 'Croissant'],
                ['CR0002', 'Croissant Butter', 25000, 25, 5, 'Croissant'],
                ['CR0003', 'Croissant Hazelnut Choco', 30000, 30, 5, 'Croissant'],
                ['RB001', 'Ayam Sambal Matah', 35000, 29, 10, 'Rice Bowl'],
                ['RB002', 'Beef Sambal Matah', 40000, 30, 10, 'Rice Bowl'],
                ['RB003', 'Cakalang Sambal Bawang', 40000, 25, 10, 'Rice Bowl'],
                ['P001', 'Aglio olio', 45000, 30, 10, 'Pasta'],
                ['P002', 'Bolognese', 35000, 20, 10, 'Pasta'],
                ['P003', 'Alfredo', 40000, 30, 10, 'Pasta'],
                ['SN001', 'French Fries', 25000, 29, 10, 'Snack'],
                ['SN002', 'Cireng Sambal Rujak', 25000, 30, 10, 'Snack'],
                ['SN003', 'Chips', 25000, 29, 10, 'Snack'],
                ['CC002', 'Cheesecake Original', 30000, 25, 10, 'Cheesecake'],
                ['CC001', 'Cheesecake Brulee', 30000, 20, 10, 'Cheesecake'],
                ['CC003', 'Cheesecake Matcha', 30000, 25, 10, 'Cheesecake'],
            ];

            foreach ($produks as $data) {
            Produk::firstOrCreate(
                ['kode' => $data[0]],
                [
                    'nama' => $data[1],
                    'harga' => $data[2],
                    'stok' => $data[3],
                    'stok_minimum' => $data[4],
                    'kategori_id' => $kategori[$data[5]],
                ]
            );
           }

        });
    }
}