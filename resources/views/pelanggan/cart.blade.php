<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="bg-white rounded shadow-sm p-4 mb-4">
        <h2>Keranjang Belanja</h2>
        <p class="text-muted mb-0">
            Nomor Meja: {{ $meja->nomor_meja }}
        </p>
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

    @if(count($cart) > 0)

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">

                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($cart as $item)
                                <tr>
                                    <td>{{ $item['nama'] }}</td>

                                    <td>
                                        Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <form action="{{ route('pelanggan.cart.update', [$meja->kode_qr, $item['produk_id']]) }}"
                                              method="POST"
                                              class="d-flex gap-2">
                                            @csrf
                                            @method('PUT')

                                            <input type="number"
                                                   name="jumlah"
                                                   value="{{ $item['jumlah'] }}"
                                                   min="1"
                                                   class="form-control"
                                                   style="width: 85px"
                                                   required>

                                            <button type="submit"
                                                    class="btn btn-warning btn-sm">
                                                Ubah
                                            </button>
                                        </form>
                                    </td>

                                    <td>
                                        Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <form action="{{ route('pelanggan.cart.remove', [$meja->kode_qr, $item['produk_id']]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="text-end">
                    <h4>
                        Total:
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </h4>
                </div>

            </div>
        </div>

    @else

        <div class="alert alert-info">
            Keranjang masih kosong. Silakan pilih produk terlebih dahulu.
        </div>

    @endif

    <div class="mt-3 d-flex gap-2">

        <a href="{{ route('pelanggan.menu', $meja->kode_qr) }}"
           class="btn btn-secondary">
            Kembali ke Menu
        </a>

        @if(count($cart) > 0)
            <a href="{{ route('pelanggan.checkout', $meja->kode_qr) }}"
               class="btn btn-success">
                Lanjut Checkout
            </a>
        @endif

    </div>

</div>

</body>
</html>