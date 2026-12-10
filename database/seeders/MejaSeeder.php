<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Meja;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 10 meja
        for ($i = 1; $i <= 10; $i++) {

            // Melewati meja yang sudah tersedia
            if (Meja::where('nomor_meja', $i)->exists()) {
                continue;
            }

            // Membuat kode QR unik
            do {
                $kodeQr = 'MEJA-' . strtoupper(Str::random(10));
            } while (
                Meja::where('kode_qr', $kodeQr)->exists()
            );

            // Menyimpan meja
            Meja::create([
                'nomor_meja' => $i,
                'kode_qr' => $kodeQr,
            ]);
        }
    }
}