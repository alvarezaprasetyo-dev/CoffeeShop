<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index($kode_qr)
    {
        $meja = Meja::where('kode_qr', $kode_qr)->firstOrFail();

        // Memastikan keranjang milik meja yang sedang dibuka
        if (session('kode_qr_meja') !== $meja->kode_qr) {
            return redirect()
                ->route('pelanggan.menu', $kode_qr)
                ->with('error', 'Keranjang tidak ditemukan. Silakan pilih produk kembali.');
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('pelanggan.menu', $kode_qr)
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        return view('pelanggan.checkout', compact('meja', 'cart', 'total'));
    }

    // Menyimpan pesanan ke database
    public function store(Request $request, $kode_qr)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
        ]);

        $meja = Meja::where('kode_qr', $kode_qr)->firstOrFail();

        if (session('kode_qr_meja') !== $meja->kode_qr) {
            return redirect()
                ->route('pelanggan.menu', $kode_qr)
                ->with('error', 'Keranjang tidak sesuai dengan meja ini.');
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('pelanggan.menu', $kode_qr)
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            $pesanan = DB::transaction(function () use ($cart, $meja, $request) {

                $total = 0;
                $daftarProduk = [];

                // Memeriksa ulang produk dan stok dari database
                foreach ($cart as $item) {
                    $produk = Produk::where('id', $item['produk_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $jumlah = (int) $item['jumlah'];

                    if ($jumlah < 1 || $jumlah > $produk->stok) {
                        throw new \RuntimeException(
                            'Stok produk ' . $produk->nama . ' tidak mencukupi.'
                        );
                    }

                    $subtotal = $produk->harga * $jumlah;
                    $total += $subtotal;

                    $daftarProduk[] = [
                        'produk' => $produk,
                        'jumlah' => $jumlah,
                        'harga' => $produk->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                // Membuat data pesanan utama
                $pesanan = Pesanan::create([
                    'kode_pesanan' => 'ORD-' . strtoupper(Str::random(10)),
                    'meja_id' => $meja->id,
                    'nama_pelanggan' => $request->nama_pelanggan,
                    'tanggal' => now(),
                    'total' => $total,
                    'status' => 'menunggu_pembayaran',
                ]);

                // Menyimpan rincian setiap produk yang dipesan
                foreach ($daftarProduk as $item) {
                    DetailPesanan::create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $item['produk']->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                // Membuat catatan pembayaran dengan status pending
                Pembayaran::create([
                    'pesanan_id' => $pesanan->id,
                    'metode' => null,
                    'referensi_gateway' => null,
                    'jumlah' => $total,
                    'status' => 'pending',
                    'waktu_bayar' => null,
                ]);

                return $pesanan;
            });

            // Keranjang dibersihkan setelah pesanan berhasil disimpan
            session()->forget(['cart', 'kode_qr_meja']);

            $pesanan->load(['detailPesanans.produk', 'meja', 'pembayaran']);

            return view('pelanggan.checkout-success', compact('pesanan'));

        } catch (\RuntimeException $e) {
            return redirect()
                ->route('pelanggan.cart', $kode_qr)
                ->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('pelanggan.cart', $kode_qr)
                ->with('error', 'Pesanan gagal disimpan. Silakan coba kembali.');
        }
    }
}