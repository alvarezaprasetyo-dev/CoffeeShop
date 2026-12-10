<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class KasirDashboardController extends Controller
{
    public function index()
    {
        // Mengambil seluruh pesanan yang sudah dibayar
        $pesanans = Pesanan::with([
            'meja',
            'pembayaran'
        ])
        ->whereHas('pembayaran', function ($query) {
            $query->where('status', 'paid');
        })
        ->latest()
        ->get();

        // Total pesanan dibayar
        $totalPesanan = $pesanans->count();

        // Total pesanan diproses
        $pesananDiproses = $pesanans
            ->where('status', 'diproses')
            ->count();

        // Total pesanan selesai
        $pesananSelesai = $pesanans
            ->where('status', 'selesai')
            ->count();

        // Total pendapatan
        $totalPendapatan = $pesanans->sum('total');

        // Lima pesanan terbaru
        $pesananTerbaru = $pesanans->take(5);

        return view('dashboard.kasir', compact(
            'totalPesanan',
            'pesananDiproses',
            'pesananSelesai',
            'totalPendapatan',
            'pesananTerbaru'
        ));
    }
}