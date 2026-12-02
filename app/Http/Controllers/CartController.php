<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menambahkan produk ke keranjang
    public function add(Request $request, $kode_qr)
    {
        $meja = Meja::where('kode_qr', $kode_qr)->firstOrFail();

        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart = session()->get('cart', []);

        $key = $produk->id;

        $jumlahLama = $cart[$key]['jumlah'] ?? 0;
        $jumlahBaru = $jumlahLama + (int) $request->jumlah;

        if ($jumlahBaru > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $cart[$key] = [
            'produk_id' => $produk->id,
            'nama' => $produk->nama,
            'harga' => $produk->harga,
            'jumlah' => $jumlahBaru,
        ];

        session()->put('cart', $cart);
        session()->put('kode_qr_meja', $meja->kode_qr);

        return redirect()
            ->route('pelanggan.menu', $kode_qr)
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Menampilkan keranjang
    public function index($kode_qr)
    {
        $meja = Meja::where('kode_qr', $kode_qr)->firstOrFail();

        // Pastikan keranjang tidak tertukar dengan meja lain
        if (session('kode_qr_meja') !== $meja->kode_qr) {
            session()->forget('cart');
            session()->put('kode_qr_meja', $meja->kode_qr);
        }

        $cart = session()->get('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        return view('pelanggan.cart', compact('meja', 'cart', 'total'));
    }

    // Mengubah jumlah produk
    public function update(Request $request, $kode_qr, $produk_id)
    {
        $meja = Meja::where('kode_qr', $kode_qr)->firstOrFail();

        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$produk_id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $produk = Produk::findOrFail($produk_id);

        if ($request->jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $cart[$produk_id]['jumlah'] = (int) $request->jumlah;

        session()->put('cart', $cart);
        session()->put('kode_qr_meja', $meja->kode_qr);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function remove($kode_qr, $produk_id)
    {
        $meja = Meja::where('kode_qr', $kode_qr)->firstOrFail();

        $cart = session()->get('cart', []);

        unset($cart[$produk_id]);

        session()->put('cart', $cart);
        session()->put('kode_qr_meja', $meja->kode_qr);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}