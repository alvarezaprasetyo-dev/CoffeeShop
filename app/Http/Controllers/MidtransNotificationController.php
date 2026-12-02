<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->all();

        // Ambil data notifikasi Midtrans
        $orderId = $data['order_id'] ?? '';
        $statusCode = $data['status_code'] ?? '';
        $grossAmount = $data['gross_amount'] ?? '';
        $signatureKey = $data['signature_key'] ?? '';

        // Pastikan data penting tersedia
        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.'
            ], 400);
        }

        // Verifikasi Signature Secret Key
        $serverSignature = hash(
            'sha512',
            $orderId .
            $statusCode .
            $grossAmount .
            config('midtrans.signature_key')
        );

        if (!hash_equals($serverSignature, $signatureKey)) {
            Log::warning('Signature Midtrans tidak valid.', [
                'order_id' => $orderId
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.'
            ], 403);
        }

        try {
            DB::transaction(function () use ($data, $orderId, $grossAmount) {

                // Cari pesanan berdasarkan kode pesanan
                $pesanan = Pesanan::where('kode_pesanan', $orderId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pastikan jumlah pembayaran sesuai dengan total pesanan
                if (
                    number_format((float) $pesanan->total, 2, '.', '') !==
                    number_format((float) $grossAmount, 2, '.', '')
                ) {
                    throw new \RuntimeException(
                        'Jumlah pembayaran tidak sesuai dengan total pesanan.'
                    );
                }

                // Kunci data pembayaran
                $pembayaran = Pembayaran::where('pesanan_id', $pesanan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $transactionStatus = $data['transaction_status'] ?? '';
                $fraudStatus = $data['fraud_status'] ?? null;
                $paymentType = $data['payment_type'] ?? null;

                // Cek apakah pembayaran berhasil
                $berhasil =
                    in_array($transactionStatus, ['settlement', 'capture']) &&
                    ($data['status_code'] ?? '') === '200' &&
                    (is_null($fraudStatus) || $fraudStatus === 'accept');

                // Hindari pengurangan stok berulang
                if ($berhasil && $pembayaran->status !== 'paid') {

                    // Ambil detail pesanan
                    $pesanan->load('detailPesanans');

                    foreach ($pesanan->detailPesanans as $detail) {

                        // Kunci stok produk
                        $produk = Produk::where('id', $detail->produk_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($produk->stok < $detail->jumlah) {
                            throw new \RuntimeException(
                                'Stok produk ' . $produk->nama .
                                ' tidak mencukupi saat pembayaran dikonfirmasi.'
                            );
                        }

                        // Kurangi stok setelah pembayaran terverifikasi
                        $produk->decrement('stok', $detail->jumlah);
                    }

                    $pembayaran->status = 'paid';
                    $pembayaran->waktu_bayar = now();
                    $pesanan->status = 'diproses';
               } elseif ($pembayaran->status !== 'paid') {

                    if (in_array($transactionStatus, ['expire', 'cancel', 'deny'])) {
                        $pembayaran->status = $transactionStatus;
                    } elseif ($transactionStatus === 'pending') {
                        $pembayaran->status = 'pending';
                    }
                }

                // Simpan informasi pembayaran
                $pembayaran->metode = $paymentType;
                $pembayaran->referensi_gateway =
                    $data['transaction_id'] ?? $pembayaran->referensi_gateway;

                $pembayaran->save();
                $pesanan->save();
            });

            return response()->json([
                'message' => 'Notifikasi berhasil diproses.'
            ], 200);

        } catch (\Throwable $e) {

            Log::error('Gagal memproses notifikasi Midtrans.', [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Gagal memproses notifikasi.'
            ], 500);
        }
    }
}