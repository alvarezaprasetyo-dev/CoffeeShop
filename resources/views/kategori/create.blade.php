@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<div class="mb-4">
    <h3>Tambah Kategori</h3>
    <p class="text-muted">
        Tambahkan kategori utama atau subkategori baru.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.kategori.store') }}"
              method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>

                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}"
                       placeholder="Contoh: Beverages, Coffee, Dessert"
                       required>

                @error('nama')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Jenis Kategori</label>

                <select name="parent_id"
                        class="form-select @error('parent_id') is-invalid @enderror">

                    <option value="">
                        Kategori Utama
                    </option>

                    @foreach($kategoriUtama as $utama)
                        <option value="{{ $utama->id }}"
                            {{ old('parent_id', $parent?->id) == $utama->id ? 'selected' : '' }}>

                            Subkategori dari {{ $utama->nama }}

                        </option>
                    @endforeach

                </select>

                @error('parent_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Pilih Kategori Utama jika ingin membuat kategori baru.
                    Pilih nama kategori induk jika ingin membuat subkategori.
                </small>
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-dark">
                    Simpan Kategori
                </button>

                <a href="{{ route('admin.kategori.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>
</div>

@endsection