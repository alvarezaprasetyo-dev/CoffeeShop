<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ==========================================
    // HALAMAN LAPORAN PENJUALAN
    // ==========================================

    public function index(Request $request)
    {
        $data = $this->dataLaporan($request);

        return view('manajer.laporan.index', $data);
    }


    // ==========================================
    // EKSPOR LAPORAN PDF
    // ==========================================

    public function pdf(Request $request)
    {
        // Ambil data laporan berdasarkan filter
        $data = $this->dataLaporan($request);

        // Buat dokumen PDF
        $pdf = Pdf::loadView(
            'manajer.laporan.pdf',
            $data
        )->setPaper('a4', 'landscape');

        // Tentukan nama file PDF
        $namaFile = 'Laporan-Penjualan-'
            . $data['periode']
            . '-'
            . now()->format('Y-m-d')
            . '.pdf';

        // Unduh file PDF
        return $pdf->download($namaFile);
    }


    // ==========================================
    // MENGAMBIL DATA LAPORAN
    // ==========================================

    private function dataLaporan(Request $request): array
    {
        // ======================================
        // VALIDASI FILTER
        // ======================================

        $request->validate([

            'periode' =>
                'nullable|in:harian,mingguan,bulanan,custom,semua',

            'tanggal_awal' =>
                'required_if:periode,custom|nullable|date',

            'tanggal_akhir' =>
                'required_if:periode,custom|nullable|date|after_or_equal:tanggal_awal',

        ]);


        // ======================================
        // PERIODE DEFAULT
        // ======================================

        $periode = $request->input('periode') ?? 'bulanan';

        $tanggalAwal = null;

        $tanggalAkhir = null;


        // ======================================
        // FILTER PERIODE LAPORAN
        // ======================================

        switch ($periode) {

            // LAPORAN HARIAN

            case 'harian':

                $tanggalAwal = Carbon::today();

                $tanggalAkhir = Carbon::today()->endOfDay();

                break;


            // LAPORAN MINGGUAN

            case 'mingguan':

                $tanggalAwal = Carbon::now()->startOfWeek();

                $tanggalAkhir = Carbon::now()->endOfWeek();

                break;


            // LAPORAN BULANAN

            case 'bulanan':

                $tanggalAwal = Carbon::now()->startOfMonth();

                $tanggalAkhir = Carbon::now()->endOfMonth();

                break;


            // LAPORAN TANGGAL KHUSUS

            case 'custom':

                $tanggalAwal = Carbon::parse(
                    $request->tanggal_awal
                )->startOfDay();

                $tanggalAkhir = Carbon::parse(
                    $request->tanggal_akhir
                )->endOfDay();

                break;


            // SEMUA TRANSAKSI

            case 'semua':

                $tanggalAwal = null;

                $tanggalAkhir = null;

                break;

        }


        // ======================================
        // MENGAMBIL DATA TRANSAKSI BERHASIL
        // ======================================

        $pesanans = Pesanan::with([

            'meja',

            'pembayaran',

            'detailPesanans.produk'

        ])

        ->whereHas('pembayaran', function ($query) use (
            $tanggalAwal,
            $tanggalAkhir
        ) {

            // Hanya pembayaran yang berhasil

            $query->where('status', 'paid');

            // Filter berdasarkan waktu pembayaran

            if ($tanggalAwal && $tanggalAkhir) {

                $query->whereBetween('waktu_bayar', [

                    $tanggalAwal,

                    $tanggalAkhir

                ]);

            }

        })

        ->latest()

        ->get();


        // ======================================
        // TOTAL TRANSAKSI
        // ======================================

        $totalTransaksi = $pesanans->count();


        // ======================================
        // TOTAL PENDAPATAN
        // ======================================

        $totalPendapatan = $pesanans->sum(

            function ($pesanan) {

                return $pesanan->pembayaran->jumlah ?? 0;

            }

        );


        // ======================================
        // TOTAL PRODUK TERJUAL
        // ======================================

        $totalProdukTerjual = $pesanans->sum(

            function ($pesanan) {

                return $pesanan->detailPesanans
                    ->sum('jumlah');

            }

        );


        // ======================================
        // TOTAL PESANAN SELESAI
        // ======================================

        $totalSelesai = $pesanans

            ->where('status', 'selesai')

            ->count();


        // ======================================
        // TOTAL PESANAN DIPROSES
        // ======================================

        $totalDiproses = $pesanans

            ->where('status', 'diproses')

            ->count();


        // ======================================
        // MENGEMBALIKAN DATA LAPORAN
        // ======================================

        return compact(

            'pesanans',

            'periode',

            'tanggalAwal',

            'tanggalAkhir',

            'totalTransaksi',

            'totalPendapatan',

            'totalProdukTerjual',

            'totalSelesai',

            'totalDiproses'

        );
    }
}