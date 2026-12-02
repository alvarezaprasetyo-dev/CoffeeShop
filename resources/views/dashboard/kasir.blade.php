@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER DASHBOARD --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Dashboard Kasir</h2>

            <p class="text-muted">
                Selamat datang, {{ auth()->user()->nama ?? auth()->user()->name ?? ucfirst(auth()->user()->role) }}!
            </p>
        </div>

    </div>


    {{-- RINGKASAN PESANAN --}}

    <div class="row mb-4">

        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white shadow-sm h-100">
                <div class="card-body">
                    <h6>Total Pesanan Dibayar</h6>
                    <h2>{{ $totalPesanan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark shadow-sm h-100">
                <div class="card-body">
                    <h6>Pesanan Diproses</h6>
                    <h2>{{ $pesananDiproses }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white shadow-sm h-100">
                <div class="card-body">
                    <h6>Pesanan Selesai</h6>
                    <h2>{{ $pesananSelesai }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-dark text-white shadow-sm h-100">
                <div class="card-body">
                    <h6>Total Pembayaran</h6>
                    <h3>
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>


    {{-- MENU KASIR --}}

    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">

                    <h4>Kelola Pesanan</h4>

                    <p class="text-muted">
                        Lihat, periksa, dan selesaikan pesanan pelanggan.
                    </p>

                    <a href="{{ route('kasir.pesanan.index') }}"
                       class="btn btn-primary w-100">

                        Kelola Pesanan

                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">

                    <h4>Riwayat Transaksi</h4>

                    <p class="text-muted">
                        Lihat riwayat pembayaran pelanggan.
                    </p>

                    <a href="{{ route('kasir.riwayat') }}"
                       class="btn btn-success w-100">

                        Riwayat Transaksi

                    </a>

                </div>
            </div>
        </div>

    </div>


    {{-- PESANAN TERBARU --}}

    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">Pesanan Terbaru</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Meja</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pesananTerbaru as $pesanan)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $pesanan->kode_pesanan }}</td>

                                <td>{{ $pesanan->nama_pelanggan }}</td>

                                <td>
                                    {{ $pesanan->meja->nomor_meja ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        Lunas
                                    </span>
                                </td>

                                <td>

                                    @if($pesanan->status === 'diproses')

                                        <span class="badge bg-warning text-dark">
                                            Diproses
                                        </span>

                                    @elseif($pesanan->status === 'selesai')

                                        <span class="badge bg-success">
                                            Selesai
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            {{ $pesanan->status }}
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{-- TOMBOL DETAIL --}}

                                    <a href="{{ route('kasir.pesanan.show', $pesanan->id) }}"
                                       class="btn btn-info btn-sm mb-1">

                                        Lihat Detail

                                    </a>


                                    {{-- TOMBOL SELESAIKAN --}}

                                    @if(
                                        $pesanan->status === 'diproses' &&
                                        $pesanan->pembayaran?->status === 'paid'
                                    )

                                        <form action="{{ route('kasir.pesanan.selesai', $pesanan->id) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-success btn-sm mb-1"
                                                    onclick="return confirm('Yakin pesanan sudah selesai?')">

                                                Selesaikan

                                            </button>

                                        </form>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center text-muted py-4">

                                    Belum ada pesanan yang sudah dibayar.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <a href="{{ route('kasir.pesanan.index') }}"
               class="btn btn-outline-primary">

                Lihat Semua Pesanan

            </a>

        </div>

    </div>

</div>

@endsection