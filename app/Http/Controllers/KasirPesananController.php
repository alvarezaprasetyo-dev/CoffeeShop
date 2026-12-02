<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class KasirPesananController extends Controller
{
    // ==========================================
    // KELOLA PESANAN
    // ==========================================

    public function index()
    {
        $pesanans = Pesanan::with([
            'meja',
            'pembayaran',
            'detailPesanans.produk'
        ])
        ->whereHas('pembayaran', function ($query) {
            $query->where('status', 'paid');
        })
        ->latest()
        ->get();

        return view('kasir.pesanan.index', compact('pesanans'));
    }


    // ==========================================
    // LIHAT DETAIL PESANAN
    // ==========================================

    public function show($id)
    {
        $pesanan = Pesanan::with([
            'meja',
            'pembayaran',
            'detailPesanans.produk'
        ])
        ->whereHas('pembayaran', function ($query) {
            $query->where('status', 'paid');
        })
        ->findOrFail($id);

        return view('kasir.pesanan.show', compact('pesanan'));
    }


    // ==========================================
    // SELESAIKAN PESANAN
    // ==========================================

    public function selesai($id)
    {
        return DB::transaction(function () use ($id) {

            $pesanan = Pesanan::lockForUpdate()
                ->findOrFail($id);

            $pembayaran = $pesanan->pembayaran()
                ->lockForUpdate()
                ->first();

            // Pastikan pesanan sudah dibayar
            if (!$pembayaran || $pembayaran->status !== 'paid') {
                return back()->with(
                    'error',
                    'Pesanan belum dibayar.'
                );
            }

            // Cegah penyelesaian pesanan berulang
            if ($pesanan->status === 'selesai') {
                return back()->with(
                    'error',
                    'Pesanan sudah selesai sebelumnya.'
                );
            }

            // Pastikan pesanan sedang diproses
            if ($pesanan->status !== 'diproses') {
                return back()->with(
                    'error',
                    'Status pesanan tidak dapat diselesaikan.'
                );
            }

            // Update status pesanan
            $pesanan->status = 'selesai';
            $pesanan->save();

            return redirect()
                ->route('kasir.pesanan.index')
                ->with(
                    'success',
                    'Pesanan berhasil diselesaikan.'
                );
        });
    }


    // ==========================================
    // RIWAYAT TRANSAKSI
    // ==========================================

    public function riwayat()
    {
        $pesanans = Pesanan::with([
            'meja',
            'pembayaran'
        ])
        ->whereHas('pembayaran', function ($query) {
            $query->where('status', 'paid');
        })
        ->latest()
        ->get();

        $totalPendapatan = $pesanans->sum('total');

        return view('kasir.pesanan.riwayat', compact(
            'pesanans',
            'totalPendapatan'
        ));
    }
}