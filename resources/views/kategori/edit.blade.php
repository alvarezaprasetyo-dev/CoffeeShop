@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<h3 class="mb-4">Edit Kategori</h3>

<form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="nama" class="form-control"
               value="{{ old('nama', $kategori->nama) }}" required>

        @error('nama')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-dark">Simpan Perubahan</button>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>

@endsection