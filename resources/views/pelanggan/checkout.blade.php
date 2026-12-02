<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="bg-white rounded shadow-sm p-4 mb-4">
        <h2>Checkout Pesanan</h2>
        <p class="text-muted mb-0">
            Silakan periksa pesanan sebelum mengonfirmasi.
        </p>
        <hr>
        <h5>Nomor Meja: {{ $meja->nomor_meja }}</h5>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">Data Pelanggan</h5>

            <form action="{{ route('pelanggan.checkout.store', $meja->kode_qr) }}"
                  method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Nama Pelanggan</label>

                    <input type="text"
                           name="nama_pelanggan"
                           class="form-control"
                           placeholder="Masukkan nama Anda"
                           value="{{ old('nama_pelanggan') }}"
                           maxlength="100"
                           required>

                    @error('nama_pelanggan')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <h5 class="mb-3">Ringkasan Pesanan</h5>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($cart as $item)
                                <tr>
                                    <td>{{ $item['nama'] }}</td>

                                    <td>
                                        Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                    </td>

                                    <td>{{ $item['jumlah'] }}</td>

                                    <td>
                                        Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end mb-4">
                    <h4>
                        Total Pembayaran:
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </h4>
                </div>

                <button type="submit"
                        class="btn btn-success w-100"
                        onclick="return confirm('Apakah Anda yakin ingin mengonfirmasi pesanan?')">
                    Konfirmasi Pesanan
                </button>

            </form>

            <a href="{{ route('pelanggan.cart', $meja->kode_qr) }}"
               class="btn btn-secondary w-100 mt-2">
                Kembali ke Keranjang
            </a>

        </div>
    </div>

</div>

</body>
</html>