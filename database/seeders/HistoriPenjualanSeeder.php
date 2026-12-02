<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HistoriPenjualanSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil data produk dan meja
        $produks = DB::table('produks')->get();
        $mejas = DB::table('mejas')->get();

        // Memastikan produk dan meja tersedia
        if ($produks->isEmpty() || $mejas->isEmpty()) {
            $this->command->error(
                'Data produk atau meja belum tersedia.'
            );
            return;
        }

        // Nama pelanggan simulasi
        $pelanggans = [
            'Andi', 'Budi', 'Citra', 'Dinda',
            'Eka', 'Fajar', 'Gilang', 'Hana',
            'Indah', 'Jihan', 'Kevin', 'Lina',
            'Maya', 'Nanda', 'Putri', 'Rizky',
            'Sinta', 'Taufik', 'Wulan', 'Yoga'
        ];

        $jumlahTransaksi = 0;
        $jumlahDilewati = 0;

        // Perulangan bulan Juni sampai November 2026
        for ($bulan = 6; $bulan <= 11; $bulan++) {

            // Membuat 10 transaksi setiap bulan
            for ($i = 1; $i <= 10; $i++) {

                // Membuat kode pesanan unik
                $kodePesanan = sprintf(
                    'HIST-2026%02d-%03d',
                    $bulan,
                    $i
                );

                // Mencegah transaksi duplikat
                if (
                    DB::table('pesanans')
                        ->where('kode_pesanan', $kodePesanan)
                        ->exists()
                ) {
                    $jumlahDilewati++;
                    continue;
                }

                // Membuat tanggal transaksi historis
                $tanggal = Carbon::create(
                    2026,
                    $bulan,
                    rand(1, 25),
                    rand(9, 20),
                    rand(0, 59),
                    0
                );

                DB::transaction(function () use (
                    $produks,
                    $mejas,
                    $pelanggans,
                    $tanggal,
                    $kodePesanan,
                    &$jumlahTransaksi
                ) {

                    // Memilih meja secara acak
                    $meja = $mejas->random();

                    // Memilih pelanggan secara acak
                    $namaPelanggan =
                        $pelanggans[array_rand($pelanggans)];

                    // Memilih 1 sampai 3 jenis produk
                    $produkTerpilih = $produks->random(
                        rand(1, min(3, $produks->count()))
                    );

                    $total = 0;
                    $details = [];

                    // Menghitung detail pesanan
                    foreach ($produkTerpilih as $produk) {

                        $jumlah = rand(1, 4);
                        $harga = $produk->harga;
                        $subtotal = $harga * $jumlah;

                        $total += $subtotal;

                        $details[] = [
                            'produk_id' => $produk->id,
                            'harga_satuan' => $harga,
                            'jumlah' => $jumlah,
                            'subtotal' => $subtotal,
                            'created_at' => $tanggal,
                            'updated_at' => $tanggal,
                        ];
                    }

                    // Menyimpan pesanan historis
                    $pesananId = DB::table('pesanans')
                        ->insertGetId([
                            'kode_pesanan' => $kodePesanan,
                            'meja_id' => $meja->id,
                            'nama_pelanggan' => $namaPelanggan,

                            // Kolom tanggal yang sebelumnya belum diisi
                            'tanggal' => $tanggal,

                            'total' => $total,
                            'status' => 'selesai',
                            'created_at' => $tanggal,
                            'updated_at' => $tanggal,
                        ]);

                    // Menyimpan detail pesanan
                    foreach ($details as $detail) {

                        $detail['pesanan_id'] = $pesananId;

                        DB::table('detail_pesanans')
                            ->insert($detail);
                    }

                    // Menyimpan pembayaran simulasi
                    DB::table('pembayarans')->insert([
                        'pesanan_id' => $pesananId,
                        'metode' => 'qris',
                        'referensi_gateway' => $kodePesanan,
                        'jumlah' => $total,
                        'status' => 'paid',
                        'waktu_bayar' => $tanggal,
                        'snap_token' => null,
                        'payment_url' => null,
                        'created_at' => $tanggal,
                        'updated_at' => $tanggal,
                    ]);

                    $jumlahTransaksi++;
                });
            }
        }

        // Menampilkan hasil seeder
        $this->command->info(
            $jumlahTransaksi .
            ' transaksi historis berhasil ditambahkan.'
        );

        $this->command->info(
            $jumlahDilewati .
            ' transaksi dilewati karena sudah tersedia.'
        );
    }
}