<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meja;
use Illuminate\Support\Str;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 3 meja awal

        for ($i = 1; $i <= 3; $i++) {

            // Periksa apakah nomor meja sudah ada

            $meja = Meja::where(
                'nomor_meja', $i
            )->first();

            if ($meja) {
                continue;
            }


            // Membuat kode QR unik

            do {

                $kodeQr = 'MEJA-' .
                    strtoupper(Str::random(10));

            } while (
                Meja::where('kode_qr', $kodeQr)->exists()
            );


            // Menyimpan data meja

            Meja::create([
                'nomor_meja' => $i,
                'kode_qr' => $kodeQr,
                'status' => 'tersedia',
            ]);

        }
    }
}