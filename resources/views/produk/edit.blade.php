@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<h3 class="mb-4">Edit Produk</h3>

<form action="{{ route('admin.produk.update', $produk->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" class="form-select" required>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}"
                    {{ $produk->kategori_id == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Kode Produk</label>
        <input type="text" name="kode" class="form-control"
               value="{{ $produk->kode }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama" class="form-control"
               value="{{ $produk->nama }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control"
               value="{{ $produk->harga }}" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control"
               value="{{ $produk->stok }}" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok Minimum</label>
        <input type="number" name="stok_minimum" class="form-control"
               value="{{ $produk->stok_minimum }}" min="0" required>
    </div>

    <button class="btn btn-dark">Simpan Perubahan</button>
    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>

@endsection