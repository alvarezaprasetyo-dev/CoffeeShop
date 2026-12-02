@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Riwayat Transaksi</h2>
            <p class="text-muted">
                Riwayat pembayaran pelanggan Coffee Shop.
            </p>
        </div>

        <a href="{{ route('kasir.dashboard') }}"
           class="btn btn-secondary">
            Kembali ke Dashboard
        </a>

    </div>


    {{-- RINGKASAN TRANSAKSI --}}

    <div class="row mb-4">

        <div class="col-md-6 mb-3">

            <div class="card bg-primary text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Transaksi Berhasil</h6>

                    <h2 class="fw-bold">
                        {{ $pesanans->count() }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-6 mb-3">

            <div class="card bg-success text-white shadow-sm h-100">

                <div class="card-body">

                    <h6>Total Pembayaran</h6>

                    <h2 class="fw-bold">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- TABEL RIWAYAT TRANSAKSI --}}

    <div class="card shadow-sm">

        <div class="card-header bg-white">

            <h5 class="mb-0 fw-bold">
                Daftar Riwayat Transaksi
            </h5>

        </div>

        <div class="card-body">

            {{-- PENCARIAN TRANSAKSI --}}

            <div class="mb-3">

                <input type="text"
                       id="cariTransaksi"
                       class="form-control"
                       placeholder="Cari kode pesanan, pelanggan, meja, atau metode pembayaran...">

            </div>


            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Meja</th>
                            <th>Metode Pembayaran</th>
                            <th>Total</th>
                            <th>Status Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Waktu Bayar</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody id="tabelTransaksi">

                        @forelse($pesanans as $pesanan)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>
                                        {{ $pesanan->kode_pesanan }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $pesanan->nama_pelanggan }}
                                </td>

                                <td>
                                    {{ $pesanan->meja->nomor_meja ?? '-' }}
                                </td>

                                <td>

                                    {{ strtoupper(
                                        $pesanan->pembayaran->metode ?? '-'
                                    ) }}

                                </td>

                                <td>

                                    Rp {{ number_format(
                                        $pesanan->total,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                <td>

                                    @if($pesanan->pembayaran?->status === 'paid')

                                        <span class="badge bg-success">
                                            Lunas
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Belum Lunas
                                        </span>

                                    @endif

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

                                    {{ $pesanan->pembayaran->waktu_bayar
                                        ? \Carbon\Carbon::parse(
                                            $pesanan->pembayaran->waktu_bayar
                                        )->format('d/m/Y H:i')
                                        : '-' }}

                                </td>

                                <td>

                                    <a href="{{ route(
                                        'kasir.pesanan.show',
                                        $pesanan->id
                                    ) }}"
                                       class="btn btn-info btn-sm">

                                        Lihat Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10"
                                    class="text-center text-muted py-4">

                                    Belum ada riwayat transaksi.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- SCRIPT PENCARIAN --}}

<script>

    document.getElementById('cariTransaksi')
        .addEventListener('input', function () {

            const keyword = this.value.toLowerCase();

            const rows = document.querySelectorAll(
                '#tabelTransaksi tr'
            );

            rows.forEach(function (row) {

                const text = row.textContent.toLowerCase();

                row.style.display = text.includes(keyword)
                    ? ''
                    : 'none';

            });

        });

</script>

@endsection