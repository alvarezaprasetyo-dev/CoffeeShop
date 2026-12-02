@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard Manajer</h2>

            <p class="text-muted mb-0">
                Selamat datang,
                {{ auth()->user()->nama ?? auth()->user()->name ?? ucfirst(auth()->user()->role) }}!
            </p>
        </div>
    </div>


    {{-- FILTER PERIODE --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header text-white"
             style="background-color: #6f4e37;">

            <h5 class="mb-0">
                Filter Periode Penjualan
            </h5>

        </div>

        <div class="card-body">

            <form method="GET" action="{{ url()->current() }}">

                <div class="row align-items-end">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               name="tanggal_awal"
                               class="form-control"
                               value="{{ old('tanggal_awal', $tanggalAwal) }}"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ old('tanggal_akhir', $tanggalAkhir) }}"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">

                        <button type="submit"
                                class="btn text-white"
                                style="background-color: #6f4e37;">
                            Terapkan Filter
                        </button>

                        <a href="{{ url()->current() }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

            @if($errors->any())

                <div class="alert alert-danger mb-3">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>

            @endif

            <small class="text-muted">

                Periode:
                {{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }}

                sampai

                {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}

            </small>

        </div>

    </div>


    {{-- INFORMASI DATA SIMULASI --}}

    <div class="alert alert-secondary">

        <strong>Informasi:</strong>

        Dashboard dapat mencakup data historis simulasi
        dan transaksi pengujian Midtrans Sandbox.

    </div>


    {{-- PEMBERITAHUAN DATA KOSONG --}}

    @if($dataKosong)

        <div class="alert alert-info">

            Tidak ada transaksi pembayaran berhasil
            pada periode yang dipilih.

            Silakan pilih periode lain.

        </div>

    @endif


    {{-- PERINGATAN STOK --}}

    @if($stokMenipis->count() > 0)

        <div class="alert alert-warning shadow-sm mb-4">

            <h5>⚠️ Peringatan Stok Menipis!</h5>

            <p>
                Terdapat {{ $stokMenipis->count() }}
                produk yang perlu segera di-restock.
            </p>

            @foreach($stokMenipis as $produk)

                <div class="mb-1">

                    <strong>{{ $produk->nama }}</strong>

                    — Sisa stok: {{ $produk->stok }}

                    (Minimum: {{ $produk->stok_minimum }})

                    @if($produk->stok <= 0)

                        <span class="badge bg-danger">
                            Habis
                        </span>

                    @endif

                </div>

            @endforeach

        </div>

    @endif


    {{-- RINGKASAN PENDAPATAN --}}

    <div class="row mb-3">

        <div class="col-md-4 mb-3">

            <div class="card bg-success text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Pendapatan Periode</h6>

                    <h3>
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card bg-primary text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Pendapatan Hari Ini</h6>

                    <h3>
                        Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                    </h3>

                    <small>Dalam periode terpilih</small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card bg-dark text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Pendapatan Bulan Ini</h6>

                    <h3>
                        Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                    </h3>

                    <small>Dalam periode terpilih</small>

                </div>

            </div>

        </div>

    </div>


    {{-- INDIKATOR ANALITIK BISNIS --}}

    <div class="row mb-3">

        <div class="col-md-3 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Transaksi</h6>

                    <h2>{{ $totalTransaksi }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Rata-rata Transaksi</h6>

                    <h4 style="color: #6f4e37;">

                        Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}

                    </h4>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Produk Terjual</h6>

                    <h2 class="text-primary">
                        {{ $totalProdukTerjual }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Produk Terlaris</h6>

                    <h5 class="text-success">

                        {{ $produkTerlaris->first()->nama ?? '-' }}

                    </h5>

                    <small class="text-muted">

                        {{ $produkTerlaris->first()->total_terjual ?? 0 }}

                        produk terjual

                    </small>

                </div>

            </div>

        </div>

    </div>


    {{-- RINGKASAN OPERASIONAL --}}

    <div class="row mb-4">

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Produk Master</h6>

                    <h2>{{ $totalProduk }}</h2>

                    <small class="text-muted">
                        Kondisi saat ini
                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Pesanan Diproses</h6>

                    <h2 class="text-warning">
                        {{ $pesananDiproses }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h6>Pesanan Selesai</h6>

                    <h2 class="text-success">
                        {{ $pesananSelesai }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- GRAFIK PENDAPATAN BULANAN --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">
                Grafik Pendapatan Bulanan
            </h5>

        </div>

        <div class="card-body">

            @if($dataKosong)

                <p class="text-center text-muted">
                    Tidak ada data pendapatan pada periode ini.
                </p>

            @else

                <div style="height: 320px;">

                    <canvas id="grafikPenjualan"></canvas>

                </div>

            @endif

        </div>

    </div>


    {{-- GRAFIK PRODUK TERLARIS --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">
                Grafik Produk Terlaris
            </h5>

        </div>

        <div class="card-body">

            @if($produkTerlaris->isEmpty())

                <p class="text-center text-muted">
                    Belum ada data produk terjual.
                </p>

            @else

                <div style="height: 320px;">

                    <canvas id="grafikProduk"></canvas>

                </div>

            @endif

        </div>

    </div>


    {{-- TABEL PRODUK TERLARIS --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">
                Peringkat Produk Terlaris
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($produkTerlaris as $produk)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $produk->nama }}
                                </td>

                                <td>
                                    {{ $produk->total_terjual }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3"
                                    class="text-center text-muted">

                                    Belum ada data penjualan.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- TRANSAKSI TERBARU --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">
                Transaksi Terbaru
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
                            <th>Metode</th>
                            <th>Total</th>
                            <th>Status Pesanan</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transaksiTerbaru as $pesanan)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>

                                    {{ $pesanan->kode_pesanan }}

                                    @if(str_starts_with($pesanan->kode_pesanan, 'HIST-'))

                                        <span class="badge bg-secondary">
                                            Simulasi
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $pesanan->nama_pelanggan }}
                                </td>

                                <td>
                                    {{ $pesanan->meja->nomor_meja ?? '-' }}
                                </td>

                                <td>
                                    {{ strtoupper($pesanan->pembayaran->metode ?? '-') }}
                                </td>

                                <td>

                                    Rp {{ number_format($pesanan->total, 0, ',', '.') }}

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

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-muted">

                                    Belum ada transaksi berhasil
                                    pada periode ini.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- CHART JS --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>

    // ==========================================
    // GRAFIK PENDAPATAN BULANAN
    // ==========================================

    const grafikPenjualan =
        document.getElementById('grafikPenjualan');

    if (grafikPenjualan) {

        new Chart(grafikPenjualan, {

            type: 'line',

            data: {

                labels: @json($labelGrafik),

                datasets: [{

                    label: 'Pendapatan Bulanan',

                    data: @json($dataGrafik),

                    borderColor: '#6f4e37',

                    backgroundColor: 'rgba(111, 78, 55, 0.15)',

                    borderWidth: 3,

                    pointRadius: 5,

                    pointBackgroundColor: '#6f4e37',

                    fill: true,

                    tension: 0.3

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    tooltip: {

                        callbacks: {

                            label: function(context) {

                                return 'Pendapatan: Rp ' +
                                    context.parsed.y.toLocaleString('id-ID');

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function(value) {

                                return 'Rp ' +
                                    value.toLocaleString('id-ID');

                            }

                        }

                    }

                }

            }

        });

    }


    // ==========================================
    // GRAFIK PRODUK TERLARIS
    // ==========================================

    const grafikProduk =
        document.getElementById('grafikProduk');

    if (grafikProduk) {

        new Chart(grafikProduk, {

            type: 'bar',

            data: {

                labels: @json($labelProduk),

                datasets: [{

                    label: 'Jumlah Produk Terjual',

                    data: @json($dataProduk),

                    backgroundColor: [

                        '#6f4e37',
                        '#a47148',
                        '#c89f78',
                        '#8b5e3c',
                        '#d9b99b'

                    ],

                    borderRadius: 6,

                    borderWidth: 1

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        display: false

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            precision: 0

                        }

                    }

                }

            }

        });

    }

</script>

@endsection