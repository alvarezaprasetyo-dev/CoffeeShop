<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja - Coffee Shop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/ui-coffee.css') }}">

    <style>
        :root {
            --coffee: #432719;
            --brown: #9f5438;
            --cream: #fffaf3;
            --gold: #f1d9aa;
            --border: #e7d9ca;
            --text: #432719;
        }

        * {
            box-sizing: border-box;
        }

        body.customer-page {
            background: #f7f1e9;
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            min-height: 100vh;
        }

        .cart-navbar {
            background: var(--coffee);
            color: white;
            padding: 22px 0;
        }

        .cart-navbar h4 {
            font-weight: 700;
            margin: 0;
        }

        .cart-navbar p {
            color: #ead8bd;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .customer-brand-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }

        .cart-logo {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--cream);
            color: var(--coffee);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
        }

        .cart-container {
            max-width: 1150px;
            margin: 35px auto;
        }

        .cart-card {
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(67, 39, 25, .06);
            overflow: hidden;
        }

        .cart-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
        }

        .cart-card-header h4 {
            font-weight: 700;
            margin: 0;
        }

        .cart-table {
            margin: 0;
        }

        .cart-table thead th {
            background: #eee0d1;
            color: var(--coffee);
            padding: 17px 15px;
            font-size: 13px;
            white-space: nowrap;
        }

        .cart-table tbody td {
            padding: 18px 15px;
            vertical-align: middle;
            font-size: 14px;
            border-color: var(--border);
        }

        .product-name {
            font-weight: 600;
        }

        .product-price {
            color: var(--brown);
            font-weight: 600;
            white-space: nowrap;
        }

        .quantity-input {
            width: 75px;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 7px;
            text-align: center;
        }

        .btn-coffee {
            background: var(--brown);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
        }

        .btn-coffee:hover {
            background: var(--coffee);
            color: white;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--coffee);
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
        }

        .btn-gold:hover {
            background: #e8c98e;
            color: var(--coffee);
        }

        .btn-delete {
            background: #ae493e;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 13px;
        }

        .btn-delete:hover {
            background: #8e352d;
            color: white;
        }

        .cart-summary {
            background: #f5eadb;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
            margin-top: 22px;
        }

        .cart-total {
            font-size: 27px;
            font-weight: 700;
            color: var(--brown);
        }

        .empty-cart {
            padding: 65px 20px;
            text-align: center;
        }

        .empty-cart i {
            font-size: 65px;
            color: #c6a77e;
        }

        .empty-cart h4 {
            margin-top: 18px;
            font-weight: 700;
        }

        .cart-footer {
            text-align: center;
            color: #917e6c;
            font-size: 12px;
            padding: 20px;
        }

        @media(max-width: 768px) {
            .cart-container {
                margin: 20px 10px;
            }

            .cart-card-header {
                padding: 18px;
            }

            .cart-total {
                font-size: 22px;
            }

            .cart-actions {
                flex-direction: column;
            }

            .cart-actions a {
                width: 100%;
                text-align: center;
            }

            .cart-table tbody td {
                padding: 12px 10px;
            }
        }
    </style>
</head>

<body class="customer-page">

<!-- HEADER -->
<header class="cart-navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">
            <div class="cart-logo">
                <img src="{{ asset('image/brand/logo-coffee.png') }}"
                alt="Logo Coffee Shop"
                class="customer-brand-logo">
            </div>

            <div>
                <h4>Coffee Shop</h4>
                <p>
                    <i class="bi bi-geo-alt-fill"></i>
                    Nomor Meja: {{ $meja->nomor_meja }}
                </p>
            </div>
        </div>

        <i class="bi bi-bag-check-fill fs-2"
           style="color: var(--gold);"></i>

    </div>
</header>


<div class="container cart-container">

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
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


    <!-- JUDUL -->
    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-cart3 me-2"></i>
            Keranjang Belanja
        </h2>

        <p class="text-muted mb-0">
            Periksa kembali pesanan favoritmu sebelum checkout.
        </p>
    </div>


    @if(count($cart) > 0)

        <!-- DAFTAR PRODUK -->
        <div class="cart-card">

            <div class="cart-card-header">
                <h4>
                    <i class="bi bi-bag-heart me-2"></i>
                    Daftar Pesanan
                </h4>
            </div>

            <div class="table-responsive">

                <table class="table cart-table align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($cart as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="product-name">
                                        {{ $item['nama'] }}
                                    </div>
                                </td>

                                <td class="product-price">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </td>

                                <td>

                                    <form
                                        action="{{ route('pelanggan.cart.update', [$meja->kode_qr, $item['produk_id']]) }}"
                                        method="POST"
                                        class="d-flex align-items-center gap-2">

                                        @csrf
                                        @method('PUT')

                                        <input type="number"
                                               name="jumlah"
                                               value="{{ $item['jumlah'] }}"
                                               min="1"
                                               class="quantity-input"
                                               required>

                                        <button type="submit"
                                                class="btn btn-gold btn-sm">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>

                                    </form>

                                </td>

                                <td class="product-price">
                                    Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                </td>

                                <td>

                                    <form
                                        action="{{ route('pelanggan.cart.remove', [$meja->kode_qr, $item['produk_id']]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-delete">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>


        <!-- RINGKASAN TOTAL -->
        <div class="cart-summary">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        Total Pembayaran
                    </h5>

                    <small class="text-muted">
                        Pastikan pesanan sudah benar.
                    </small>
                </div>

                <div class="cart-total">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </div>

            </div>

        </div>


        <!-- TOMBOL -->
        <div class="d-flex justify-content-between gap-3 mt-4 cart-actions flex-wrap">

            <a href="{{ route('pelanggan.menu', $meja->kode_qr) }}"
               class="btn btn-gold">

                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Menu

            </a>

            <a href="{{ route('pelanggan.checkout', $meja->kode_qr) }}"
               class="btn btn-coffee">

                Lanjut Checkout
                <i class="bi bi-arrow-right ms-2"></i>

            </a>

        </div>

    @else

        <!-- KERANJANG KOSONG -->
        <div class="cart-card">

            <div class="empty-cart">

                <i class="bi bi-cart-x"></i>

                <h4>Keranjang Masih Kosong</h4>

                <p class="text-muted">
                    Yuk, pilih menu favoritmu dan nikmati hidangan
                    dari Coffee Shop kami.
                </p>

                <a href="{{ route('pelanggan.menu', $meja->kode_qr) }}"
                   class="btn btn-coffee mt-3">

                    <i class="bi bi-cup-hot me-2"></i>
                    Lihat Menu

                </a>

            </div>

        </div>

    @endif

</div>


<!-- FOOTER -->
<footer class="cart-footer">
    <i class="bi bi-cup-hot-fill me-1"></i>
    Coffee Shop Kelompok 4 &copy; 2026
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>