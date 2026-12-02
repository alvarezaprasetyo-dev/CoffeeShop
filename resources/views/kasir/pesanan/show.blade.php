@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">Detail Pesanan</h2>

        <a href="{{ route('kasir.pesanan.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>

    {{-- NOTIFIKASI --}}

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


    {{-- INFORMASI PESANAN --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-dark text-white">
            Informasi Pesanan
        </div>

        <div class="card-body">

            <p>
                <strong>Kode Pesanan:</strong>
                {{ $pesanan->kode_pesanan }}
            </p>

            <p>
                <strong>Nama Pelanggan:</strong>
                {{ $pesanan->nama_pelanggan }}
            </p>

            <p>
                <strong>Nomor Meja:</strong>
                {{ $pesanan->meja->nomor_meja ?? '-' }}
            </p>

            <p>
                <strong>Status Pesanan:</strong>

                @if($pesanan->status === 'diproses')

                    <span class="badge bg-warning text-dark">
                        Diproses
                    </span>

                @elseif($pesanan->status === 'selesai')

                    <span class="badge bg-success">
                        Selesai
                    </span>

                @else

                    {{ $pesanan->status }}

                @endif
            </p>

            <p>
                <strong>Metode Pembayaran:</strong>
                {{ strtoupper($pesanan->pembayaran->metode ?? '-') }}
            </p>

            <p>
                <strong>Status Pembayaran:</strong>

                @if($pesanan->pembayaran?->status === 'paid')

                    <span class="badge bg-success">
                        Lunas
                    </span>

                @else

                    <span class="badge bg-warning text-dark">
                        Belum Lunas
                    </span>

                @endif
            </p>

            <p>
                <strong>Waktu Pembayaran:</strong>
                {{ $pesanan->pembayaran->waktu_bayar ?? '-' }}
            </p>

        </div>

    </div>


    {{-- DETAIL PRODUK --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">Daftar Produk Pesanan</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pesanan->detailPesanans as $detail)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $detail->produk->nama ?? 'Produk tidak tersedia' }}
                                </td>

                                <td>
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td>{{ $detail->jumlah }}</td>

                                <td>
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    Detail produk tidak ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="4" class="text-end">
                                Total Pembayaran
                            </th>

                            <th>
                                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>


    {{-- SELESAIKAN PESANAN --}}

    @if(
        $pesanan->status === 'diproses' &&
        $pesanan->pembayaran?->status === 'paid'
    )

        <form action="{{ route('kasir.pesanan.selesai', $pesanan->id) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <button type="submit"
                    class="btn btn-success btn-lg w-100"
                    onclick="return confirm('Yakin pesanan sudah selesai disiapkan?')">

                Selesaikan Pesanan

            </button>

        </form>

    @elseif($pesanan->status === 'selesai')

        <div class="alert alert-success text-center">
            Pesanan ini sudah selesai diproses.
        </div>

    @endif

</div>

@endsection