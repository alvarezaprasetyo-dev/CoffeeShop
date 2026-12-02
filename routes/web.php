<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// MODELS
use App\Models\Produk;
use App\Models\Pesanan;

// CONTROLLERS
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\KasirPesananController;
use App\Http\Controllers\ManajerController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\Controller;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect('/login');
    }

    return match (strtolower(trim(Auth::user()->role))) {

        'admin' => redirect('/admin/dashboard'),

        'kasir' => redirect('/kasir/dashboard'),

        'manajer' => redirect('/manajer/dashboard'),

        default => abort(403, 'Role pengguna tidak dikenali.'),

    };

});


// ==========================================
// LOGIN DAN LOGOUT
// ==========================================

Route::get('/login', [
    AuthController::class, 'showLogin'
])
->middleware('guest')
->name('login');


Route::post('/login', [
    AuthController::class, 'login'
])
->middleware('guest');


Route::post('/logout', [
    AuthController::class, 'logout'
])
->middleware('auth')
->name('logout');


// ==========================================
// PELANGGAN
// ==========================================

// Menu pelanggan berdasarkan QR Code meja

Route::get('/meja/{kode_qr}', [
    CustomerOrderController::class, 'index'
])->name('pelanggan.menu');


// ==========================================
// KERANJANG BELANJA
// ==========================================

// Tambah produk ke keranjang

Route::post('/meja/{kode_qr}/keranjang', [
    CartController::class, 'add'
])->name('pelanggan.cart.add');


// Menampilkan keranjang

Route::get('/meja/{kode_qr}/keranjang', [
    CartController::class, 'index'
])->name('pelanggan.cart');


// Update jumlah produk

Route::put('/meja/{kode_qr}/keranjang/{produk_id}', [
    CartController::class, 'update'
])->name('pelanggan.cart.update');


// Hapus produk dari keranjang

Route::delete('/meja/{kode_qr}/keranjang/{produk_id}', [
    CartController::class, 'remove'
])->name('pelanggan.cart.remove');


// ==========================================
// CHECKOUT PELANGGAN
// ==========================================

Route::get('/meja/{kode_qr}/checkout', [
    CheckoutController::class, 'index'
])->name('pelanggan.checkout');


Route::post('/meja/{kode_qr}/checkout', [
    CheckoutController::class, 'store'
])->name('pelanggan.checkout.store');


// ==========================================
// PEMBAYARAN MIDTRANS SNAP
// ==========================================

Route::post('/pembayaran/{kode_pesanan}', [
    PaymentController::class, 'pay'
])->name('pelanggan.pembayaran.pay');


// ==========================================
// WEBHOOK MIDTRANS
// ==========================================

Route::post('/midtrans/notification', [
    MidtransNotificationController::class, 'handle'
])->name('midtrans.notification');


// ==========================================
// ADMIN
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        // ==================================
        // DASHBOARD ADMIN
        // ==================================

        Route::get('/dashboard', function () {

            // Mengambil produk dengan stok menipis

            $stokMenipis = Produk::whereColumn(
                'stok',
                '<=',
                'stok_minimum'
            )->get();

            return view('dashboard.admin', compact(
                'stokMenipis'
            ));

        })->name('dashboard');


        // ==================================
        // CRUD KATEGORI
        // ==================================

        Route::resource(
            'kategori',
            KategoriController::class
        )->except(['show']);


        // ==================================
        // CRUD PRODUK
        // ==================================

        Route::resource(
            'produk',
            ProdukController::class
        )->except(['show']);


        // ==================================
        // CETAK QR CODE MEJA
        // ==================================

        Route::get('/meja/{meja}/cetak-qr', [
            MejaController::class,
            'cetakQr'
        ])->name('meja.cetak-qr');


        // ==================================
        // CRUD MEJA
        // ==================================

        Route::resource(
            'meja',
            MejaController::class
        )->except(['show']);

    });


// ==========================================
// KASIR
// ==========================================

Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {


        // ==================================
        // DASHBOARD KASIR
        // ==================================

        Route::get('/dashboard', function () {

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


            // Total pembayaran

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

        })->name('dashboard');


        // ==================================
        // KELOLA PESANAN
        // ==================================

        Route::get('/pesanan', [
            KasirPesananController::class,
            'index'
        ])->name('pesanan.index');


        // ==================================
        // RIWAYAT TRANSAKSI
        // ==================================

        Route::get('/riwayat-transaksi', [
            KasirPesananController::class,
            'riwayat'
        ])->name('riwayat');


        // ==================================
        // LIHAT DETAIL PESANAN
        // ==================================

        Route::get('/pesanan/{id}', [
            KasirPesananController::class,
            'show'
        ])->name('pesanan.show');


        // ==================================
        // SELESAIKAN PESANAN
        // ==================================

        Route::patch('/pesanan/{id}/selesai', [
            KasirPesananController::class,
            'selesai'
        ])->name('pesanan.selesai');

    });


// ==========================================
// MANAJER
// ==========================================

Route::middleware(['auth', 'role:manajer'])
    ->prefix('manajer')
    ->name('manajer.')
    ->group(function () {


        // ==================================
        // DASHBOARD MANAJER
        // ==================================

        Route::get('/dashboard', [
            ManajerController::class,
            'index'
        ])->name('dashboard');


        // ==================================
        // LAPORAN PENJUALAN
        // ==================================

        Route::get('/laporan', [
            LaporanController::class,
            'index'
        ])->name('laporan');


        // ==================================
        // EKSPOR PDF LAPORAN PENJUALAN
        // ==================================

        Route::get('/laporan/pdf', [
            LaporanController::class,
            'pdf'
        ])->name('laporan.pdf');


        // ==================================
        // PREDIKSI PENJUALAN METODE SMA
        // ==================================

        Route::get('/prediksi', [
            PrediksiController::class,
            'index'
        ])->name('prediksi');

    });