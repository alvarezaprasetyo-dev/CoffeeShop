@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Pengelolaan Pesanan</h2>
            <p class="text-muted">
                Daftar pesanan pelanggan yang sudah dibayar.
            </p>
        </div>

        <a href="{{ route('kasir.dashboard') }}"
           class="btn btn-secondary">
            Kembali ke Dashboard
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


    {{-- RINGKASAN PESANAN --}}

    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6>Total Pesanan Dibayar</h6>
                    <h2>{{ $totalPesanan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-dark shadow-sm">
                <div class="card-body">
                    <h6>Pesanan Diproses</h6>
                    <h2>
                        {{ $pesananDiproses }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6>Pesanan Selesai</h6>
                    <h2>
                        {{ $pesananSelesai }}
                    </h2>
                </div>
            </div>
        </div>

    </div>


    {{-- TABEL PESANAN --}}

    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Pesanan Pelanggan</h5>
        </div>

        <div class="card-body">
            {{-- PENCARIAN DAN FILTER PESANAN --}}
            <form action="{{ route('kasir.pesanan.index') }}"
                method="GET"
                class="row g-2 mb-3">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kode pesanan atau nama pelanggan..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>

                        <option value="diproses"
                            {{ request('status') === 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option value="selesai"
                            {{ request('status') === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('kasir.pesanan.index') }}"
                    class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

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
                            <th>Waktu Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pesanans as $pesanan)

                        <tr>

                            <td>{{ $pesanans->firstItem() + $loop->index }}</td>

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
                                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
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
                                {{ $pesanan->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td>

                                <a href="{{ route('kasir.pesanan.show', $pesanan->id) }}"
                                   class="btn btn-info btn-sm mb-1">
                                    Detail
                                </a>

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
                                                onclick="return confirm('Apakah pesanan ini sudah selesai?')">
                                            Selesaikan
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9"
                                class="text-center text-muted py-4">
                                Belum ada pesanan yang sudah dibayar.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $pesanans->links() }}
            </div>

        </div>

    </div>

</div>

@endsection