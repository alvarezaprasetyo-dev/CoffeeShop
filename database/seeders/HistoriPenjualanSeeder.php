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
        $produks = DB::table('produks')->get()->values();
        $mejas = DB::table('mejas')->get()->values();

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

        $jumlahProdukTersedia = $produks->count();
        $jumlahMejaTersedia = $mejas->count();
        $jumlahPelanggan = count($pelanggans);

        $maksJenisProduk = min(3, $jumlahProdukTersedia);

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

                // Menentukan tanggal dan waktu secara tetap
                $hari = (($bulan * 7 + $i * 2) % 25) + 1;
                $jam = 9 + (($bulan + $i) % 12);
                $menit = ($bulan * 13 + $i * 7) % 60;

                $tanggal = Carbon::create(
                    2026,
                    $bulan,
                    $hari,
                    $jam,
                    $menit,
                    0
                );

                DB::transaction(function () use (
                    $produks,
                    $mejas,
                    $pelanggans,
                    $tanggal,
                    $kodePesanan,
                    $bulan,
                    $i,
                    $jumlahProdukTersedia,
                    $jumlahMejaTersedia,
                    $jumlahPelanggan,
                    $maksJenisProduk,
                    &$jumlahTransaksi
                ) {

                    // Memilih meja berdasarkan pola tetap
                    $indeksMeja = ($bulan + $i) % $jumlahMejaTersedia;
                    $meja = $mejas->get($indeksMeja);

                    // Memilih pelanggan berdasarkan pola tetap
                    $indeksPelanggan = (
                        ($bulan * 10 + $i) % $jumlahPelanggan
                    );

                    $namaPelanggan = $pelanggans[$indeksPelanggan];

                    // Menentukan jumlah jenis produk (1 sampai 3)
                    $jumlahJenisProduk = (
                        ($bulan + $i) % $maksJenisProduk
                    ) + 1;

                    $total = 0;
                    $details = [];

                    // Memilih produk berdasarkan indeks tetap
                    for ($j = 0; $j < $jumlahJenisProduk; $j++) {

                        $indeksProduk = (
                            ($bulan * 10 + $i - 1 + $j)
                            % $jumlahProdukTersedia
                        );

                        $produk = $produks->get($indeksProduk);

                        // Menentukan jumlah pembelian (1 sampai 4)
                        $jumlah = (
                            ($bulan + $i + $j) % 4
                        ) + 1;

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