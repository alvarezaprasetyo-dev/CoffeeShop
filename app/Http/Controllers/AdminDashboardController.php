<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Mengambil produk dengan stok menipis
        $stokMenipis = Produk::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->get();

        return view('dashboard.admin', compact(
            'stokMenipis'
        ));
    }
}