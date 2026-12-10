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
    <h3>Data Kategori</h3>

    <a href="{{ route('admin.kategori.create') }}" class="btn btn-dark">
        + Tambah Kategori
    </a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($kategoris as $kategori)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $kategori->nama }}</td>
                <td>
                    <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus kategori ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">
                    Belum ada kategori.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection