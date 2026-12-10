@extends('layouts.app')

@section('title', 'Data Kategori')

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
    <div>
        <h3>Data Kategori</h3>
        <p class="text-muted mb-0">
            Kelola kategori utama dan subkategori produk.
        </p>
    </div>

    <a href="{{ route('admin.kategori.create') }}"
       class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Kategori Utama
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        @forelse($kategoris as $kategori)

            {{-- KATEGORI UTAMA --}}
            <div class="border rounded mb-3">

                <div class="d-flex justify-content-between
                            align-items-center p-3 bg-light">

                    <div>
                        <i class="bi bi-folder-fill text-warning me-2"></i>

                        <strong>{{ $kategori->nama }}</strong>

                        <span class="badge bg-dark ms-2">
                            Kategori Utama
                        </span>
                    </div>

                    <div class="d-flex gap-2">

                        <a href="{{ route('admin.kategori.create', ['parent_id' => $kategori->id]) }}"
                           class="btn btn-success btn-sm">
                            <i class="bi bi-plus-lg"></i>
                            Tambah Subkategori
                        </a>

                        <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus kategori utama ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Hapus
                            </button>

                        </form>

                    </div>
                </div>

                {{-- DAFTAR SUBKATEGORI --}}
                <div class="p-3">

                    @forelse($kategori->children as $subkategori)

                        <div class="d-flex justify-content-between
                                    align-items-center py-2 border-bottom">

                            <div class="ms-3">
                                <i class="bi bi-arrow-return-right me-2 text-muted"></i>

                                {{ $subkategori->nama }}

                                <span class="badge bg-secondary ms-2">
                                    Subkategori
                                </span>
                            </div>

                            <div class="d-flex gap-2">

                                <a href="{{ route('admin.kategori.edit', $subkategori->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.kategori.destroy', $subkategori->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus subkategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </div>

                    @empty

                        <p class="text-muted mb-0 ms-3">
                            Belum ada subkategori.
                        </p>

                    @endforelse

                </div>

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-folder2-open fs-1 text-muted"></i>

                <p class="mt-3">
                    Belum ada kategori.
                </p>
            </div>

        @endforelse

    </div>
</div>

@endsection