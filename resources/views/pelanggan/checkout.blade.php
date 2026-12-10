<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout Pesanan - Coffee Shop</title>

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

        .checkout-navbar {
            background: var(--coffee);
            color: white;
            padding: 22px 0;
        }

        .checkout-navbar h4 {
            font-weight: 700;
            margin: 0;
        }

        .checkout-navbar p {
            color: #ead8bd;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .checkout-logo {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #fffaf3;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .checkout-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .checkout-container {
            max-width: 1050px;
            margin: 35px auto;
        }

        .checkout-card {
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(67, 39, 25, .06);
            overflow: hidden;
            margin-bottom: 22px;
        }

        .checkout-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
        }

        .checkout-card-header h5 {
            font-weight: 700;
            margin: 0;
        }

        .checkout-card-body {
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-control {
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 13px 15px;
            background: white;
        }

        .form-control:focus {
            border-color: var(--brown);
            box-shadow: 0 0 0 3px rgba(159, 84, 56, .12);
        }

        .table-checkout {
            margin: 0;
        }

        .table-checkout thead th {
            background: #eee0d1;
            color: var(--coffee);
            padding: 16px;
            font-size: 13px;
            white-space: nowrap;
        }

        .table-checkout tbody td {
            padding: 16px;
            vertical-align: middle;
            border-color: var(--border);
            font-size: 14px;
        }

        .product-name {
            font-weight: 600;
        }

        .product-price {
            color: var(--brown);
            font-weight: 600;
            white-space: nowrap;
        }

        .table-total {
            background: #f5eadb;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
        }

        .total-price {
            font-size: 27px;
            font-weight: 700;
            color: var(--brown);
        }

        .table-info-box {
            background: #f5eadb;
            border-radius: 12px;
            padding: 15px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .table-info-box i {
            font-size: 27px;
            color: var(--brown);
        }

        .btn-coffee {
            background: var(--brown);
            color: white;
            border: none;
            border-radius: 11px;
            padding: 13px 20px;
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
            border-radius: 11px;
            padding: 13px 20px;
            font-weight: 600;
        }

        .btn-gold:hover {
            background: #e8c98e;
            color: var(--coffee);
        }

        .checkout-footer {
            text-align: center;
            color: #917e6c;
            font-size: 12px;
            padding: 20px;
        }

        @media(max-width: 576px) {
            .checkout-container {
                margin: 20px 10px;
            }

            .checkout-card-body {
                padding: 17px;
            }

            .checkout-card-header {
                padding: 18px;
            }

            .total-price {
                font-size: 22px;
            }

            .checkout-actions {
                flex-direction: column;
            }

            .checkout-actions a,
            .checkout-actions button {
                width: 100%;
            }
        }
    </style>
</head>

<body class="customer-page">

<!-- HEADER -->
<header class="checkout-navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">

            <div class="checkout-logo">
                 <img src="{{ asset('image/brand/logo-coffee.png') }}"
                 alt="Logo Coffee Shop">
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


<div class="container checkout-container">

    <!-- JUDUL -->
    <div class="mb-4">

        <h2 class="fw-bold">
            <i class="bi bi-receipt me-2"></i>
            Checkout Pesanan
        </h2>

        <p class="text-muted mb-0">
            Periksa kembali pesananmu sebelum melakukan konfirmasi.
        </p>

    </div>


    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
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
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>
    @endif


    <!-- INFORMASI MEJA -->
    <div class="checkout-card">

        <div class="checkout-card-body">

            <div class="table-info-box">

                <i class="bi bi-shop"></i>

                <div>
                    <div class="fw-bold">
                        Pesanan Dine-in
                    </div>

                    <small class="text-muted">
                        Nomor Meja:
                        <strong>{{ $meja->nomor_meja }}</strong>
                    </small>
                </div>

            </div>

        </div>

    </div>


    <!-- FORM CHECKOUT -->
    <form action="{{ route('pelanggan.checkout.store', $meja->kode_qr) }}"
          method="POST">

        @csrf


        <!-- DATA PELANGGAN -->
        <div class="checkout-card">

            <div class="checkout-card-header">

                <h5>
                    <i class="bi bi-person-circle me-2"></i>
                    Data Pelanggan
                </h5>

            </div>

            <div class="checkout-card-body">

                <div class="mb-3">

                    <label class="form-label">
                        Nama Pelanggan
                    </label>

                    <input type="text"
                           name="nama_pelanggan"
                           class="form-control"
                           placeholder="Masukkan nama Anda"
                           value="{{ old('nama_pelanggan') }}"
                           maxlength="100"
                           autocomplete="name"
                           required>

                    @error('nama_pelanggan')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted mt-2 d-block">
                        <i class="bi bi-info-circle me-1"></i>
                        Masukkan nama untuk identitas pesanan Anda.
                    </small>

                </div>

            </div>

        </div>


        <!-- RINGKASAN PESANAN -->
        <div class="checkout-card">

            <div class="checkout-card-header">

                <h5>
                    <i class="bi bi-bag-heart me-2"></i>
                    Ringkasan Pesanan
                </h5>

            </div>

            <div class="table-responsive">

                <table class="table table-checkout align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($cart as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="product-name">
                                        {{ $item['nama'] }}
                                    </div>
                                </td>

                                <td class="product-price">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item['jumlah'] }}
                                </td>

                                <td class="product-price">
                                    Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>


        <!-- TOTAL PEMBAYARAN -->
        <div class="table-total mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        Total Pembayaran
                    </h5>

                    <small class="text-muted">
                        Total seluruh pesanan Anda.
                    </small>
                </div>

                <div class="total-price">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </div>

            </div>

        </div>


        <!-- TOMBOL AKSI -->
        <div class="d-flex justify-content-between gap-3 checkout-actions">

            <a href="{{ route('pelanggan.cart', $meja->kode_qr) }}"
               class="btn btn-gold">

                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Keranjang

            </a>

            <button type="submit"
                    class="btn btn-coffee"
                    onclick="return confirm('Apakah Anda yakin ingin mengonfirmasi pesanan?')">

                <i class="bi bi-check-circle me-2"></i>
                Konfirmasi Pesanan

            </button>

        </div>

    </form>

</div>


<!-- FOOTER -->
<footer class="checkout-footer">

    <i class="bi bi-cup-hot-fill me-1"></i>

    Coffee Shop Kelompok 4 &copy; 2026

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>