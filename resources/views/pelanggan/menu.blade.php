<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Coffee Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="bg-white rounded shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2>Coffee Shop</h2>
                <p class="text-muted mb-2">
                    Silakan pilih menu yang ingin dipesan.
                </p>
                <h5>Nomor Meja: {{ $meja->nomor_meja }}</h5>
            </div>

            <a href="{{ route('pelanggan.cart', $meja->kode_qr) }}"
               class="btn btn-success">
                Keranjang
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <h4 class="mb-3">Daftar Menu</h4>

    <div class="row">

        @forelse($produks as $produk)

            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">

                        <h5>{{ $produk->nama }}</h5>

                        <p class="text-muted">
                            Kategori: {{ $produk->kategori->nama ?? '-' }}
                        </p>

                        <h5 class="text-primary">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </h5>

                        <p class="small text-muted">
                            Stok tersedia: {{ $produk->stok }}
                        </p>

                        <form action="{{ route('pelanggan.cart.add', $meja->kode_qr) }}"
                              method="POST">
                            @csrf

                            <input type="hidden"
                                   name="produk_id"
                                   value="{{ $produk->id }}">

                            <div class="mb-2">
                                <label class="form-label">Jumlah</label>
                                <input type="number"
                                       name="jumlah"
                                       class="form-control"
                                       value="1"
                                       min="1"
                                       max="{{ $produk->stok }}"
                                       required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Tambahkan ke Keranjang
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada produk yang tersedia.
                </div>
            </div>

        @endforelse

    </div>

</div>

</body>
</html>