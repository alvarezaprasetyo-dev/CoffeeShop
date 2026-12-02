@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<h3 class="mb-4">Tambah Produk</h3>

<form action="{{ route('admin.produk.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" class="form-select" required>
            <option value="">Pilih Kategori</option>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}">
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Kode Produk</label>
        <input type="text" name="kode" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok Minimum</label>
        <input type="number" name="stok_minimum" class="form-control" min="0" required>
    </div>

    <button class="btn btn-dark">Simpan Produk</button>
    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>

@endsection