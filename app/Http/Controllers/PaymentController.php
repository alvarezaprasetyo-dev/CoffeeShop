<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    /**
     * Mengarahkan pelanggan ke halaman pembayaran Midtrans.
     */
    public function pay($kode_pesanan)
    {
        try {

            // 1. Ambil data pesanan beserta detail dan pembayarannya
            $pesanan = Pesanan::with([
                'detailPesanans.produk',
                'pembayaran',
                'meja'
            ])
            ->where('kode_pesanan', $kode_pesanan)
            ->firstOrFail();

            $pembayaran = $pesanan->pembayaran;

            // 2. Pastikan data pembayaran tersedia
            if (!$pembayaran) {
                return back()->with(
                    'error',
                    'Data pembayaran tidak ditemukan.'
                );
            }

            // 3. Pastikan pesanan belum dibayar
            if ($pembayaran->status === 'paid') {
                return back()->with(
                    'error',
                    'Pesanan ini sudah dibayar.'
                );
            }

            // 4. Periksa konfigurasi Midtrans
            if (
                empty(config('midtrans.server_key')) ||
                empty(config('midtrans.client_key'))
            ) {
                return back()->with(
                    'error',
                    'Konfigurasi Midtrans belum lengkap.'
                );
            }

            // 5. Jika URL pembayaran sudah tersedia, gunakan kembali
            if (
                !empty($pembayaran->snap_token) &&
                !empty($pembayaran->payment_url)
            ) {
                return redirect()->away($pembayaran->payment_url);
            }

            // 6. Konfigurasi Midtrans
            Config::$serverKey = config('midtrans.server_key');

            Config::$isProduction = (bool) config(
                'midtrans.is_production',
                false
            );

            Config::$isSanitized = true;
            Config::$is3ds = true;

            // 7. Siapkan detail produk untuk Midtrans
            $itemDetails = [];

            foreach ($pesanan->detailPesanans as $detail) {

                $itemDetails[] = [
                    'id' => (string) $detail->produk_id,
                    'price' => (int) round($detail->harga_satuan),
                    'quantity' => (int) $detail->jumlah,
                    'name' => substr(
                        $detail->produk->nama ?? 'Produk',
                        0,
                        50
                    ),
                ];
            }

            // 8. Membuat URL pelanggan secara dinamis
            // Mengikuti APP_URL pada file .env
            $urlPelanggan = rtrim(config('app.url'), '/')
                . '/meja/'
                . rawurlencode($pesanan->meja->kode_qr);

            // 9. Siapkan parameter transaksi Midtrans
            $params = [

                'transaction_details' => [
                    'order_id' => $pesanan->kode_pesanan,
                    'gross_amount' => (int) round($pesanan->total),
                ],

                'item_details' => $itemDetails,

                'customer_details' => [
                    'first_name' => $pesanan->nama_pelanggan,
                ],

                'credit_card' => [
                    'secure' => true,
                ],

                // Redirect setelah pembayaran
                'callbacks' => [
                    'finish' => $urlPelanggan,
                    'error' => $urlPelanggan,
                ],

                // Callback khusus GoPay
                'gopay' => [
                    'enable_callback' => true,
                    'callback_url' => $urlPelanggan,
                ],

                // Callback khusus ShopeePay
                'shopeepay' => [
                    'callback_url' => $urlPelanggan,
                ],

            ];

            // 10. Minta Snap Token dan URL pembayaran ke Midtrans
            $transaction = Snap::createTransaction($params);

            $snapToken = $transaction->token;
            $paymentUrl = $transaction->redirect_url;

            // 11. Simpan token dan URL pembayaran ke database
            $pembayaran->update([
                'snap_token' => $snapToken,
                'payment_url' => $paymentUrl,
                'metode' => 'Midtrans',
            ]);

            // 12. Arahkan pelanggan ke halaman pembayaran
            return redirect()->away($paymentUrl);

        } catch (\Throwable $e) {

            // Catat kesalahan di Laravel log
            Log::error('Midtrans Payment Error', [
                'kode_pesanan' => $kode_pesanan,
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Gagal membuat pembayaran. Silakan coba kembali.'
            );
        }
    }
}