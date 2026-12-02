@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h2 class="mb-2">Dashboard Admin</h2>
    @if($stokMenipis->count() > 0)

    <div class="alert alert-warning shadow-sm mb-4"
         style="border-radius: 10px;">

        <h5 class="alert-heading">
            ⚠️ Peringatan Stok Menipis!
        </h5>

        <p class="mb-2">
            Terdapat <strong>{{ $stokMenipis->count() }} produk</strong>
            yang perlu segera di-restock.
        </p>

        <hr>

        @foreach($stokMenipis as $produk)
            <div class="mb-2">
                <strong>{{ $produk->nama }}</strong>
                — Sisa stok: {{ $produk->stok }}
                (Minimum: {{ $produk->stok_minimum }})

                @if($produk->stok <= 0)
                    <span class="badge bg-danger">
                        Stok Habis
                    </span>
                @else
                    <span class="badge bg-warning text-dark">
                        Stok Menipis
                    </span>
                @endif
            </div>

                    @endforeach

                    <a href="{{ route('admin.produk.index') }}"
                    class="btn btn-warning btn-sm mt-2">
                        Kelola Stok Produk
                    </a>
                </div>
            @endif

    <p class="text-muted">Selamat datang di Sistem Informasi Coffee Shop.</p>

    <div class="row mt-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Data Kategori</h5>
                    <p>Kelola kategori produk coffee shop.</p>
                    <a href="{{ route('admin.kategori.index') }}"
                       class="btn btn-primary">
                        Kelola Kategori
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Data Produk</h5>
                    <p>Kelola daftar produk, harga, dan stok.</p>
                    <a href="{{ route('admin.produk.index') }}"
                       class="btn btn-primary">
                        Kelola Produk
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Data Meja</h5>
                    <p>Kelola nomor meja dan kode QR.</p>
                    <a href="{{ route('admin.meja.index') }}"
                       class="btn btn-primary">
                        Kelola Meja
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection