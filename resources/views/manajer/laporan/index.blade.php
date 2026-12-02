@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')

<style>

    @media print {

        .no-print,
        .sidebar,
        .navbar {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .main-content {
            width: 100% !important;
            padding: 0 !important;
        }

        .card {
            box-shadow: none !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

    }

    .summary-card {
        border: none;
        border-radius: 10px;
    }

</style>


<div class="container-fluid py-4">

    {{-- ==========================================
         HEADER LAPORAN
    ========================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Laporan Penjualan
            </h2>

            <p class="text-muted">
                Laporan transaksi dan pendapatan Coffee Shop.
            </p>

        </div>

        <a href="{{ route('manajer.dashboard', [], false) }}"
           class="btn btn-secondary no-print">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>


    {{-- ==========================================
         NOTIFIKASI ERROR
    ========================================== --}}

    @if($errors->any())

        <div class="alert alert-danger no-print">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    @if(session('success'))

        <div class="alert alert-success no-print">

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-danger no-print">

            {{ session('error') }}

        </div>

    @endif


    {{-- ==========================================
         FILTER PERIODE LAPORAN
    ========================================== --}}

    <div class="card shadow-sm mb-4 no-print">

        <div class="card-header">

            <h5 class="mb-0">

                <i class="bi bi-funnel"></i>

                Filter Periode

            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('manajer.laporan', [], false) }}"
                  method="GET">

                <div class="row align-items-end">

                    {{-- PILIH PERIODE --}}

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Periode Laporan
                        </label>

                        <select name="periode"
                                id="periode"
                                class="form-select">

                            <option value="harian"
                                @selected($periode === 'harian')>

                                Hari Ini

                            </option>

                            <option value="mingguan"
                                @selected($periode === 'mingguan')>

                                Minggu Ini

                            </option>

                            <option value="bulanan"
                                @selected($periode === 'bulanan')>

                                Bulan Ini

                            </option>

                            <option value="custom"
                                @selected($periode === 'custom')>

                                Tanggal Khusus

                            </option>

                            <option value="semua"
                                @selected($periode === 'semua')>

                                Semua Transaksi

                            </option>

                        </select>

                    </div>


                    {{-- TANGGAL AWAL --}}

                    <div class="col-md-3 mb-3"
                         id="tanggalAwalBox">

                        <label class="form-label">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               name="tanggal_awal"
                               id="tanggalAwal"
                               class="form-control"
                               value="{{ request('tanggal_awal') }}">

                    </div>


                    {{-- TANGGAL AKHIR --}}

                    <div class="col-md-3 mb-3"
                         id="tanggalAkhirBox">

                        <label class="form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               id="tanggalAkhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">

                    </div>


                    {{-- TOMBOL TAMPILKAN --}}

                    <div class="col-md-2 mb-3">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>

                            Tampilkan

                        </button>

                    </div>

                </div>

            </form>


            {{-- RESET FILTER --}}

            <a href="{{ route('manajer.laporan', [], false) }}"
               class="btn btn-outline-secondary btn-sm">

                <i class="bi bi-arrow-clockwise"></i>

                Reset Filter

            </a>

        </div>

    </div>


    {{-- ==========================================
         INFORMASI PERIODE
    ========================================== --}}

    <div class="alert alert-info">

        <strong>Periode Laporan:</strong>

        @if($tanggalAwal && $tanggalAkhir)

            {{ $tanggalAwal->format('d/m/Y') }}

            sampai

            {{ $tanggalAkhir->format('d/m/Y') }}

        @else

            Semua Transaksi

        @endif

        <div class="small mt-1">

            Data berdasarkan pembayaran yang sudah berhasil.

        </div>

    </div>


    {{-- ==========================================
         RINGKASAN LAPORAN
    ========================================== --}}

    <div class="row mb-4">

        {{-- TOTAL PENDAPATAN --}}

        <div class="col-md-4 mb-3">

            <div class="card summary-card bg-success text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Pendapatan</h6>

                    <h3 class="fw-bold">

                        Rp {{ number_format(
                            $totalPendapatan,
                            0,
                            ',',
                            '.'
                        ) }}

                    </h3>

                </div>

            </div>

        </div>


        {{-- TOTAL TRANSAKSI --}}

        <div class="col-md-4 mb-3">

            <div class="card summary-card bg-primary text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Transaksi</h6>

                    <h3 class="fw-bold">

                        {{ $totalTransaksi }}

                    </h3>

                </div>

            </div>

        </div>


        {{-- TOTAL PRODUK TERJUAL --}}

        <div class="col-md-4 mb-3">

            <div class="card summary-card bg-dark text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Produk Terjual</h6>

                    <h3 class="fw-bold">

                        {{ $totalProdukTerjual }}

                    </h3>

                </div>

            </div>

        </div>


        {{-- PESANAN DIPROSES --}}

        <div class="col-md-6 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Pesanan Diproses</h6>

                    <h3 class="text-warning">

                        {{ $totalDiproses }}

                    </h3>

                </div>

            </div>

        </div>


        {{-- PESANAN SELESAI --}}

        <div class="col-md-6 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Pesanan Selesai</h6>

                    <h3 class="text-success">

                        {{ $totalSelesai }}

                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- ==========================================
         TOMBOL CETAK DAN EKSPOR PDF
    ========================================== --}}

    @php

        $filterPdf = [
            'periode' => $periode
        ];

        if ($periode === 'custom') {

            $filterPdf['tanggal_awal'] =
                request('tanggal_awal');

            $filterPdf['tanggal_akhir'] =
                request('tanggal_akhir');

        }

    @endphp


    <div class="d-flex flex-wrap gap-2 mb-4 no-print">

        {{-- CETAK LAPORAN --}}

        <button type="button"
                class="btn btn-dark"
                onclick="window.print()">

            <i class="bi bi-printer"></i>

            Cetak Laporan

        </button>


        {{-- EKSPOR PDF --}}

        <a href="{{ route(
            'manajer.laporan.pdf',
            $filterPdf,
            false
        ) }}"
           class="btn btn-danger">

            <i class="bi bi-file-earmark-pdf"></i>

            Ekspor PDF

        </a>

    </div>


    {{-- ==========================================
         TABEL LAPORAN PENJUALAN
    ========================================== --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">

                Detail Laporan Penjualan

            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>Kode Pesanan</th>

                            <th>Pelanggan</th>

                            <th>Meja</th>

                            <th>Jumlah Produk</th>

                            <th>Metode</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th>Waktu Bayar</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($pesanans as $pesanan)

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>


                                <td>

                                    {{ $pesanan->kode_pesanan }}

                                </td>


                                <td>

                                    {{ $pesanan->nama_pelanggan }}

                                </td>


                                <td>

                                    {{ $pesanan->meja->nomor_meja ?? '-' }}

                                </td>


                                <td>

                                    {{ $pesanan->detailPesanans->sum('jumlah') }}

                                </td>


                                <td>

                                    {{ strtoupper(
                                        $pesanan->pembayaran->metode ?? '-'
                                    ) }}

                                </td>


                                <td>

                                    Rp {{ number_format(
                                        $pesanan->pembayaran->jumlah ?? 0,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                <td>

                                    @if($pesanan->status === 'selesai')

                                        <span class="badge bg-success">

                                            Selesai

                                        </span>

                                    @elseif($pesanan->status === 'diproses')

                                        <span class="badge bg-warning text-dark">

                                            Diproses

                                        </span>

                                    @else

                                        <span class="badge bg-secondary">

                                            {{ $pesanan->status }}

                                        </span>

                                    @endif

                                </td>


                                <td>

                                    {{ $pesanan->pembayaran?->waktu_bayar
                                        ? \Carbon\Carbon::parse(
                                            $pesanan->pembayaran->waktu_bayar
                                        )->format('d/m/Y H:i')
                                        : '-' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center text-muted py-4">

                                    Tidak ada transaksi pada periode ini.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>


                    {{-- TOTAL PENDAPATAN --}}

                    <tfoot class="table-light">

                        <tr>

                            <th colspan="6"
                                class="text-end">

                                Total Pendapatan

                            </th>

                            <th colspan="3">

                                Rp {{ number_format(
                                    $totalPendapatan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>


    {{-- ==========================================
         INFORMASI LAPORAN
    ========================================== --}}

    <div class="text-muted small text-end">

        Laporan dibuat pada:

        {{ now()->format('d/m/Y H:i') }}

        <br>

        Oleh:

        {{ auth()->user()->nama
            ?? auth()->user()->name
            ?? 'Manajer' }}

    </div>

</div>


{{-- ==========================================
     SCRIPT FILTER TANGGAL
========================================== --}}

<script>

    const periode =
        document.getElementById('periode');

    const tanggalAwalBox =
        document.getElementById('tanggalAwalBox');

    const tanggalAkhirBox =
        document.getElementById('tanggalAkhirBox');

    const tanggalAwal =
        document.getElementById('tanggalAwal');

    const tanggalAkhir =
        document.getElementById('tanggalAkhir');


    function toggleTanggal() {

        const custom = periode.value === 'custom';

        tanggalAwalBox.style.display =
            custom ? '' : 'none';

        tanggalAkhirBox.style.display =
            custom ? '' : 'none';

        tanggalAwal.required = custom;

        tanggalAkhir.required = custom;

        tanggalAwal.disabled = !custom;

        tanggalAkhir.disabled = !custom;

    }


    periode.addEventListener(
        'change',
        toggleTanggal
    );


    tanggalAwal.addEventListener(
        'change',
        function () {

            tanggalAkhir.min = tanggalAwal.value;

        }
    );


    tanggalAkhir.min = tanggalAwal.value;

    toggleTanggal();

</script>

@endsection