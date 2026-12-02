@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Tambah Meja</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.meja.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nomor Meja</label>
            <input type="number"
                   name="nomor_meja"
                   class="form-control"
                   value="{{ old('nomor_meja') }}"
                   min="1"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.meja.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection