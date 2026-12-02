<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManajerController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // VALIDASI FILTER PERIODE
        // ==========================================

        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $tanggalAwal = $request->input('tanggal_awal')
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->input('tanggal_akhir')
            ?? now()->toDateString();

        $awal = Carbon::parse($tanggalAwal)->startOfDay();
        $akhir = Carbon::parse($tanggalAkhir)->endOfDay();

        // ==========================================
        // QUERY DASAR PEMBAYARAN
        // ==========================================

        $pembayaranQuery = Pembayaran::where('status', 'paid')
            ->whereBetween('waktu_bayar', [$awal, $akhir]);

        // ==========================================
        // TOTAL PRODUK
        // ==========================================

        $totalProduk = Produk::count();

        // ==========================================
        // TOTAL TRANSAKSI
        // ==========================================

        $totalTransaksi = (clone $pembayaranQuery)
            ->count();

        // ==========================================
        // TOTAL PENDAPATAN
        // ==========================================

        $totalPendapatan = (clone $pembayaranQuery)
            ->sum('jumlah');

        // ==========================================
        // RATA-RATA TRANSAKSI
        // ==========================================

        $rataRataTransaksi = (clone $pembayaranQuery)
            ->avg('jumlah') ?? 0;

        // ==========================================
        // PENDAPATAN HARI INI
        // ==========================================

        $pendapatanHariIni = (clone $pembayaranQuery)
            ->whereDate('waktu_bayar', today())
            ->sum('jumlah');

        // ==========================================
        // PENDAPATAN BULAN INI
        // ==========================================

        $pendapatanBulanIni = (clone $pembayaranQuery)
            ->whereMonth('waktu_bayar', now()->month)
            ->whereYear('waktu_bayar', now()->year)
            ->sum('jumlah');

        // ==========================================
        // PESANAN DIPROSES
        // ==========================================

        $pesananDiproses = Pesanan::where(
            'status', 'diproses'
        )
        ->whereHas('pembayaran', function ($query) use ($awal, $akhir) {
            $query->where('status', 'paid')
                ->whereBetween('waktu_bayar', [$awal, $akhir]);
        })
        ->count();

        // ==========================================
        // PESANAN SELESAI
        // ==========================================

        $pesananSelesai = Pesanan::where(
            'status', 'selesai'
        )
        ->whereHas('pembayaran', function ($query) use ($awal, $akhir) {
            $query->where('status', 'paid')
                ->whereBetween('waktu_bayar', [$awal, $akhir]);
        })
        ->count();

        // ==========================================
        // PRODUK STOK MENIPIS
        // ==========================================

        $stokMenipis = Produk::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )
        ->orderBy('stok', 'asc')
        ->get();

        // ==========================================
        // PRODUK TERLARIS BERDASARKAN PERIODE
        // ==========================================

        $produkTerlaris = DB::table('detail_pesanans')

            ->join(
                'produks',
                'detail_pesanans.produk_id',
                '=',
                'produks.id'
            )

            ->whereExists(function ($query) use ($awal, $akhir) {

                $query->selectRaw('1')
                    ->from('pembayarans')
                    ->whereColumn(
                        'pembayarans.pesanan_id',
                        'detail_pesanans.pesanan_id'
                    )
                    ->where('pembayarans.status', 'paid')
                    ->whereBetween(
                        'pembayarans.waktu_bayar',
                        [$awal, $akhir]
                    );
            })

            ->select(
                'produks.id',
                'produks.nama',
                DB::raw(
                    'SUM(detail_pesanans.jumlah) as total_terjual'
                )
            )

            ->groupBy('produks.id', 'produks.nama')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // ==========================================
        // TOTAL PRODUK TERJUAL
        // ==========================================

        $totalProdukTerjual = DB::table('detail_pesanans')

            ->whereExists(function ($query) use ($awal, $akhir) {

                $query->selectRaw('1')
                    ->from('pembayarans')
                    ->whereColumn(
                        'pembayarans.pesanan_id',
                        'detail_pesanans.pesanan_id'
                    )
                    ->where('pembayarans.status', 'paid')
                    ->whereBetween(
                        'pembayarans.waktu_bayar',
                        [$awal, $akhir]
                    );
            })

            ->sum('detail_pesanans.jumlah');

        // ==========================================
        // TRANSAKSI TERBARU
        // ==========================================

        $transaksiTerbaru = Pesanan::with([
            'meja',
            'pembayaran'
        ])

        ->whereHas('pembayaran', function ($query) use ($awal, $akhir) {
            $query->where('status', 'paid')
                ->whereBetween('waktu_bayar', [$awal, $akhir]);
        })

        ->latest('tanggal')
        ->limit(5)
        ->get();

        // ==========================================
        // GRAFIK PENDAPATAN BULANAN
        // ==========================================

        $pendapatanPerBulan = (clone $pembayaranQuery)

            ->selectRaw(
                "DATE_FORMAT(waktu_bayar, '%Y-%m') as bulan"
            )

            ->selectRaw('SUM(jumlah) as pendapatan')

            ->groupByRaw(
                "DATE_FORMAT(waktu_bayar, '%Y-%m')"
            )

            ->orderBy('bulan', 'asc')

            ->pluck('pendapatan', 'bulan');

        $labelGrafik = [];
        $dataGrafik = [];

        $bulanAktif = $awal->copy()->startOfMonth();
        $bulanTerakhir = $akhir->copy()->startOfMonth();

        while ($bulanAktif->lte($bulanTerakhir)) {

            $kodeBulan = $bulanAktif->format('Y-m');

            $labelGrafik[] = $bulanAktif
                ->locale('id')
                ->translatedFormat('M Y');

            $dataGrafik[] = (float) (
                $pendapatanPerBulan[$kodeBulan] ?? 0
            );

            $bulanAktif->addMonth();
        }

        // ==========================================
        // GRAFIK PRODUK TERLARIS
        // ==========================================

        $labelProduk = $produkTerlaris
            ->pluck('nama')
            ->values()
            ->toArray();

        $dataProduk = $produkTerlaris
            ->pluck('total_terjual')
            ->map(function ($jumlah) {
                return (int) $jumlah;
            })
            ->values()
            ->toArray();

        // ==========================================
        // PEMERIKSAAN DATA KOSONG
        // ==========================================

        $dataKosong = $totalTransaksi === 0;

        // ==========================================
        // KIRIM DATA KE DASHBOARD
        // ==========================================

        return view('dashboard.manajer', compact(

            'tanggalAwal',
            'tanggalAkhir',
            'totalProduk',
            'totalTransaksi',
            'totalPendapatan',
            'rataRataTransaksi',
            'totalProdukTerjual',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'pesananDiproses',
            'pesananSelesai',
            'stokMenipis',
            'produkTerlaris',
            'transaksiTerbaru',
            'labelGrafik',
            'dataGrafik',
            'labelProduk',
            'dataProduk',
            'dataKosong'

        ));
    }
}