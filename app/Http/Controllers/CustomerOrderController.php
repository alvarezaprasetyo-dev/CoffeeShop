<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Produk;

class CustomerOrderController extends Controller
{
    public function index($kode_qr)
    {
        // Mencari meja berdasarkan kode QR
        $meja = Meja::where('kode_qr', $kode_qr)->firstOrFail();

        // Mengambil produk yang stoknya masih tersedia
        $produks = Produk::with('kategori')
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('pelanggan.menu', compact('meja', 'produks'));
    }
}