@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<h3 class="mb-4">Edit Produk</h3>

{{-- NOTIFIKASI VALIDASI --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            Data produk gagal diperbarui!
        </strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- FORM EDIT PRODUK --}}
<form action="{{ route('admin.produk.update', $produk->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    {{-- KATEGORI --}}
    <div class="mb-3">
        <label class="form-label">Kategori</label>

        <select name="kategori_id"
                class="form-select"
                required>

            @foreach($kategoris as $kategori)

                <option value="{{ $kategori->id }}"
                    {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>

                    {{ $kategori->nama }}

                </option>

            @endforeach

        </select>
    </div>

    {{-- KODE PRODUK --}}
    <div class="mb-3">
        <label class="form-label">Kode Produk</label>

        <input type="text"
               name="kode"
               class="form-control @error('kode') is-invalid @enderror"
               value="{{ old('kode', $produk->kode) }}"
               maxlength="255"
               required>

        <small class="text-muted">
            Kode produk tidak boleh sama dengan produk lainnya.
        </small>

        @error('kode')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- NAMA PRODUK --}}
    <div class="mb-3">
        <label class="form-label">Nama Produk</label>

        <input type="text"
               name="nama"
               class="form-control"
               value="{{ old('nama', $produk->nama) }}"
               maxlength="255"
               required>
    </div>

    {{-- HARGA --}}
    <div class="mb-3">
        <label class="form-label">Harga</label>

        <input type="number"
               name="harga"
               class="form-control"
               value="{{ old('harga', $produk->harga) }}"
               min="0"
               step="0.01"
               required>
    </div>

    {{-- STOK --}}
    <div class="mb-3">
        <label class="form-label">Stok</label>

        <input type="number"
               name="stok"
               class="form-control"
               value="{{ old('stok', $produk->stok) }}"
               min="0"
               step="1"
               required>
    </div>

    {{-- STOK MINIMUM --}}
    <div class="mb-3">
        <label class="form-label">Stok Minimum</label>

        <input type="number"
               name="stok_minimum"
               class="form-control"
               value="{{ old('stok_minimum', $produk->stok_minimum) }}"
               min="0"
               step="1"
               required>
    </div>

    {{-- TOMBOL SIMPAN --}}
    <button type="submit" class="btn btn-dark">

        <i class="bi bi-save me-1"></i>
        Simpan Perubahan

    </button>

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ route('admin.produk.index') }}"
       class="btn btn-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali

    </a>

</form>

@endsection