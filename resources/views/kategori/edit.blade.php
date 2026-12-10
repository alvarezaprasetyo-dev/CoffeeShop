@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="mb-4">
    <h3>Edit Kategori</h3>
    <p class="text-muted">
        Perbarui nama dan posisi kategori.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.kategori.update', $kategori->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>

                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $kategori->nama) }}"
                       required>

                @error('nama')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Kategori Induk</label>

                <select name="parent_id"
                        class="form-select @error('parent_id') is-invalid @enderror">

                    <option value="">
                        Kategori Utama
                    </option>

                    @foreach($kategoriUtama as $utama)
                        <option value="{{ $utama->id }}"
                            {{ (string) old('parent_id', $kategori->parent_id) === (string) $utama->id ? 'selected' : '' }}>

                            {{ $utama->nama }}

                        </option>
                    @endforeach

                </select>

                @error('parent_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Kosongkan untuk menjadikan kategori utama.
                    Pilih kategori induk untuk menjadikannya subkategori.
                </small>
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-dark">
                    Simpan Perubahan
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