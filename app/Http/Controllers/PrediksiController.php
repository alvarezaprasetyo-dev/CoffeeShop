<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PrediksiController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // VALIDASI INPUT
        // ==========================================

        $request->validate([
            'bulan_awal' => 'nullable|date_format:Y-m',
            'bulan_akhir' => 'nullable|date_format:Y-m',
            'periode' => 'nullable|integer|min:2|max:12',
        ]);

        $bulanAwal = $request->input(
            'bulan_awal',
            '2026-06'
        );

        $bulanAkhir = $request->input(
            'bulan_akhir',
            '2026-11'
        );

        $periode = (int) $request->input('periode', 3);

        $awal = Carbon::createFromFormat(
            'Y-m-d',
            $bulanAwal . '-01'
        )->startOfMonth();

        $akhir = Carbon::createFromFormat(
            'Y-m-d',
            $bulanAkhir . '-01'
        )->endOfMonth();

        if ($awal->gt($akhir)) {
            return back()->withErrors([
                'bulan_akhir' =>
                    'Bulan akhir tidak boleh sebelum bulan awal.'
            ])->withInput();
        }

        // ==========================================
        // AMBIL DATA PENDAPATAN BULANAN
        // ==========================================

        $pendapatanBulanan = Pembayaran::where(
            'status',
            'paid'
        )
        ->whereBetween('waktu_bayar', [
            $awal,
            $akhir
        ])
        ->selectRaw(
            "DATE_FORMAT(waktu_bayar, '%Y-%m') as bulan"
        )
        ->selectRaw('SUM(jumlah) as total')
        ->groupByRaw(
            "DATE_FORMAT(waktu_bayar, '%Y-%m')"
        )
        ->orderBy('bulan')
        ->pluck('total', 'bulan');

        // ==========================================
        // MENYIAPKAN DATA HISTORIS
        // ==========================================

        $dataHistoris = [];
        $labelGrafik = [];
        $dataAktual = [];
        $dataPrediksi = [];

        $bulanAktif = $awal->copy();

        while ($bulanAktif->lte($akhir)) {

            $kodeBulan = $bulanAktif->format('Y-m');

            $namaBulan = $bulanAktif
                ->locale('id')
                ->translatedFormat('F Y');

            $total = (float) (
                $pendapatanBulanan[$kodeBulan] ?? 0
            );

            $dataHistoris[] = [
                'bulan' => $namaBulan,
                'aktual' => $total,
            ];

            $labelGrafik[] = $namaBulan;
            $dataAktual[] = $total;

            $bulanAktif->addMonth();
        }

        // ==========================================
        // VARIABEL EVALUASI PREDIKSI
        // ==========================================

        $hasilPrediksi = [];

        $totalAbsoluteError = 0;
        $totalSquaredError = 0;
        $totalPercentageError = 0;

        $jumlahEvaluasi = 0;
        $jumlahMAPE = 0;

        $mae = null;
        $mse = null;
        $mape = null;

        $prediksiBerikutnya = null;

        $bulanPrediksi = $akhir->copy()
            ->startOfMonth()
            ->addMonth()
            ->locale('id')
            ->translatedFormat('F Y');

        // ==========================================
        // PERHITUNGAN SINGLE MOVING AVERAGE
        // ==========================================

        foreach ($dataHistoris as $index => $data) {

            $aktual = $data['aktual'];

            $prediksi = null;
            $error = null;
            $absoluteError = null;
            $squaredError = null;
            $percentageError = null;

            if ($index >= $periode) {

                // Mengambil data aktual periode sebelumnya

                $dataSebelumnya = array_slice(
                    $dataAktual,
                    $index - $periode,
                    $periode
                );

                // Rumus SMA

                $prediksi = array_sum(
                    $dataSebelumnya
                ) / $periode;

                // Menghitung galat

                $error = $aktual - $prediksi;

                $absoluteError = abs($error);

                $squaredError = pow($error, 2);

                $totalAbsoluteError += $absoluteError;

                $totalSquaredError += $squaredError;

                $jumlahEvaluasi++;

                // MAPE tidak dihitung jika aktual nol

                if ($aktual > 0) {

                    $percentageError =
                        ($absoluteError / $aktual) * 100;

                    $totalPercentageError +=
                        $percentageError;

                    $jumlahMAPE++;
                }
            }

            $hasilPrediksi[] = [
                'bulan' => $data['bulan'],
                'aktual' => $aktual,
                'prediksi' => $prediksi,
                'error' => $error,
                'absolute_error' => $absoluteError,
                'squared_error' => $squaredError,
                'percentage_error' => $percentageError,
            ];

            $dataPrediksi[] = $prediksi;
        }

        // ==========================================
        // MENGHITUNG MAE DAN MSE
        // ==========================================

        if ($jumlahEvaluasi > 0) {

            $mae = $totalAbsoluteError /
                $jumlahEvaluasi;

            $mse = $totalSquaredError /
                $jumlahEvaluasi;
        }

        // ==========================================
        // MENGHITUNG MAPE
        // ==========================================

        if ($jumlahMAPE > 0) {

            $mape = $totalPercentageError /
                $jumlahMAPE;
        }

        // ==========================================
        // PREDIKSI BULAN BERIKUTNYA
        // ==========================================

        $dataCukup =
            count($dataAktual) >= $periode
            && $pendapatanBulanan->isNotEmpty();

        if ($dataCukup) {

            $dataTerakhir = array_slice(
                $dataAktual,
                -$periode
            );

            $prediksiBerikutnya =
                array_sum($dataTerakhir) / $periode;

            // Menambahkan prediksi ke grafik

            $labelGrafik[] = $bulanPrediksi;

            $dataAktual[] = null;

            $dataPrediksi[] = $prediksiBerikutnya;
        }

        // ==========================================
        // TOTAL DATA TRANSAKSI
        // ==========================================

        $totalTransaksi = Pembayaran::where(
            'status',
            'paid'
        )
        ->whereBetween('waktu_bayar', [
            $awal,
            $akhir
        ])
        ->count();

        // ==========================================
        // KIRIM DATA KE VIEW
        // ==========================================

        return view('manajer.prediksi', compact(

            'bulanAwal',
            'bulanAkhir',
            'periode',
            'dataHistoris',
            'hasilPrediksi',
            'labelGrafik',
            'dataAktual',
            'dataPrediksi',
            'prediksiBerikutnya',
            'bulanPrediksi',
            'mae',
            'mse',
            'mape',
            'jumlahEvaluasi',
            'jumlahMAPE',
            'totalTransaksi',
            'dataCukup'

        ));
    }
}