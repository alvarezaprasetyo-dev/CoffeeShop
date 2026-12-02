<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder aplikasi.
     */
    public function run(): void
    {
        $this->call([

            UserSeeder::class,

            KategoriSeeder::class,

            ProdukSeeder::class,

            MejaSeeder::class,

            HistoriPenjualanSeeder::class,

        ]);
    }
}