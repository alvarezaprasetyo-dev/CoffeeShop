@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Meja</h3>
        <a href="{{ route('admin.meja.create') }}" class="btn btn-primary">
            Tambah Meja
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Meja</th>
                <th>Kode QR</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mejas as $meja)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $meja->nomor_meja }}</td>
                    <td class="text-center">
                         {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)
                            ->generate(
                                'https://week-politics-roy-mistress.trycloudflare.com/meja/'
                                . $meja->kode_qr
                            ) !!}

                        <div class="mt-2">
                            {{ $meja->kode_qr }}
                        </div>

                        <a href="{{ 'https://week-politics-roy-mistress.trycloudflare.com/meja/' . $meja->kode_qr }}"
                        target="_blank"
                        class="btn btn-sm btn-primary mt-2">
                            Buka Menu Pelanggan
                        </a>
                        
                        <a href="{{ route('admin.meja.cetak-qr', $meja->id) }}"
                        target="_blank"
                        class="btn btn-success btn-sm mt-2">
                            Cetak QR Code
                        </a>

                    </td>

                    <td>
                        <a href="{{ route('admin.meja.edit', $meja->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.meja.destroy', $meja->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus meja ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada data meja.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection