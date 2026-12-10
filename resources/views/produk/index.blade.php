@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
            </div>
        @endif
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Data Produk</h3>

    <a href="{{ route('admin.produk.create') }}" class="btn btn-dark">
        + Tambah Produk
    </a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($produks as $produk)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $produk->kode }}</td>
                <td>{{ $produk->nama }}</td>
                <td>{{ $produk->kategori->nama }}</td>
                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                <td>
                    {{ $produk->stok }}

                    @if($produk->stok <= 0)

                        <span class="badge bg-danger">
                            Stok Habis
                        </span>

                    @elseif($produk->stok <= $produk->stok_minimum)

                        <span class="badge bg-warning text-dark">
                            Stok Menipis
                        </span>

                    @else

                        <span class="badge bg-success">
                            Stok Aman
                        </span>

                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.produk.edit', $produk->id) }}"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus produk ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">
                    Belum ada produk.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection